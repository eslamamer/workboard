# Architecture Decisions

This document records the main technical decisions of WorkBoard: what was decided, why, and when the decision should be reconsidered.

Each entry follows the same structure: **Decision, Reason, Alternatives / Trade-offs**. Status is *Accepted*, or *Temporary* when the decision must be revisited before deployment.

## 1. MySQL for the application, with a dedicated database user

- **Status:** Accepted
- **Decision:** The application uses MySQL 8. It connects with a dedicated user (`workboard`) that only has privileges on the `workboard` database, not with `root`.
- **Reason:** MySQL is the intended production database. A dedicated user follows the principle of least privilege: a leaked `.env` file exposes one database instead of the whole server.
- **Alternative rejected:** SQLite for the application. It is simpler, but it differs from the production environment.

## 2. SQLite in memory for automated tests

- **Status:** Accepted, to be reviewed
- **Decision:** The test suite runs on an in-memory SQLite database. The setting lives in `phpunit.xml` and overrides the values in `.env` while tests run.
- **Reason:** Tests are fast and start from an empty database every time. They can never touch the development data stored in MySQL.
- **Trade-off:** SQLite does not behave exactly like MySQL (text search, collation, schema alterations), so a test can pass here and still fail in production.
- **Revisit:** Move the tests to MySQL before implementing search and filtering (Phase 4), before adding CI, or before deployment, whichever comes first.

## 3. Manual session-based authentication, without a starter kit

- **Status:** Accepted
- **Decision:** Registration, login and logout are implemented by hand using Laravel's `Auth` facade, the `web` guard (session driver) and the Eloquent user provider, all left at their defaults. No starter kit and no Fortify.
- **Reason:** The official starter kits add tools outside the planned stack (React, Vue, Svelte or Livewire), and authentication is a core topic the developer needs to understand, not only use. The scope of the MVP is small: register, log in, log out, edit profile, change password.
- **Alternatives:** Laravel Fortify (backend only, views written by hand) remains a valid fallback if the manual approach becomes too costly. Password reset and email verification are postponed.
- **Consequence:** Security details are our responsibility: session regeneration, generic error messages, request validation and rate limiting (see Known gaps).

## 4. Laravel Boost removed

- **Status:** Accepted
- **Decision:** Laravel Boost, installed automatically by the project installer, was removed together with the files it generated (agent guidelines, MCP configuration) and its entry in the `post-update-cmd` script.
- **Reason:** It prepares the project for AI coding agents that write application code. The goal of this project is for the developer to write and understand the code, and extra tools without a clear need are avoided.
- **Reversible:** It can be added again later with `composer require laravel/boost --dev`.

## 5. Pest as the testing framework

- **Status:** Accepted
- **Decision:** New tests are written with Pest. A `tests/Pest.php` file connects Feature tests to Laravel's `TestCase`.
- **Reason:** Pest was installed with the project and its syntax is short and readable, which suits a test suite that will grow. It runs on top of PHPUnit, so tests written in PHPUnit style (such as the two example tests) still work.
- **Alternative:** Plain PHPUnit. It remains available and may be used where convenient.

## 6. Validation through Form Requests

- **Status:** Accepted
- **Decision:** Input validation lives in Form Request classes (`RegisterRequest`, `LoginRequest`). Controllers read data only through `validated()` or `safe()->only([...])`, never through `$request->all()`.
- **Reason:** Single Responsibility: the controller coordinates, the request validates. Rules are reusable and testable on their own, and only validated fields reach the database, which complements the `#[Fillable]` list on the model.
- **Trade-off:** One extra class per form. For a rule set of one or two lines, inline `$request->validate([...])` is acceptable.
- **Convention:** `authorize()` returns `true` on public forms; route middleware (`guest`, `auth`) protects the routes.

## 7. Controller structure

- **Status:** Accepted
- **Decision:** `RegisterController` and `LoginController` are multi-action (`create` shows the form, `store` processes it). `LogoutController` and `DashboardController` are single-action controllers (`__invoke`). Login and logout are separate classes.
- **Reason:** Each class has one responsibility. A single-action controller fits something that does exactly one thing. Login and logout have different dependencies and will evolve independently.
- **Trade-off:** More files. Grouping login and logout in one controller is also a common and acceptable choice.

## 8. Login hardening

- **Status:** Accepted
- **Decision:**
  - A failed login always returns the same generic message on the `email` field, whether the email is unknown or the password is wrong, and only the email is kept in the form (`onlyInput('email')`).
  - Only `email` and `password` are passed to `Auth::attempt()`. Every non-password key in that array becomes a database condition, so an extra key such as `remember` makes the query fail.
  - "Remember me" is passed as the second argument: `Auth::attempt($credentials, $request->boolean('remember'))`.
  - The session is regenerated after success. The framework already does this inside `attempt()`; the explicit call is kept because it documents the intent.
  - Login validation checks shape only (`required`, `string`, `email`). No `min`, no `unique`, no `exists`.
- **Reason:** A generic message prevents user enumeration. Explicit credentials avoid accidental query conditions. Session regeneration prevents session fixation. Format rules in the login form would lock out existing users when registration rules change, and `exists` would leak which emails are registered.

## 9. Logout

- **Status:** Accepted
- **Decision:** Logout is a `POST` route protected by the `auth` middleware and by CSRF. The controller calls `Auth::logout()`, then `session()->invalidate()`, then `session()->regenerateToken()`, and redirects to the home route. The submit control is a `<button>` inside a form.
- **Reason:** A `GET` request must be safe, otherwise a link or an image on another site could log the user out. `logout()` clears the user and rotates the remember token, but it does not clear the rest of the session or the CSRF token, hence the two extra calls.

## 10. Route naming and redirects

- **Status:** Accepted
- **Decision:** Every route has a name (`home`, `login`, `login.store`, `register`, `register.store`, `logout`, `dashboard`). Code and views refer to routes by name (`route()`, `to_route()`), never by hard-coded path.
- **Reason:** Paths can change without touching the callers. Some framework features depend on the names: the `auth` middleware redirects guests to the route named `login`, and the default welcome page shows login and register links only if those names exist.
- **Note:** `redirect()->intended()` takes a URL, not a route name, so it is used as `intended(route('dashboard'))`.

## 11. Password minimum length in registration

- **Status:** Superseded by decision 15
- **Decision:** (original) `RegisterRequest` enforced `min:2` for the password to speed up development.
- **Reason:** Convenience while building and testing.
- **Risk:** Weak passwords reach the main branch and could reach production if forgotten.
- **Required before deployment:** restore at least `min:8`, or adopt `Password::min(8)` with additional rules, and record that decision here. See the Pre-deployment checklist.

## 12. Shared layout and Blade components

- **Status:** Accepted
- **Decision:** Pages are built with anonymous Blade components. `<x-layouts.app title="...">` holds the HTML shell, the navigation, the flash message area and the page content (`$slot`); `<x-form-errors />` renders validation errors. The framework welcome page was removed; the home page is `home.blade.php`, served by `Route::view`.
- **Reason:** The shell and navigation live in one file, so every page changes together and nothing is copy-pasted. The default welcome page did not use the layout and carried promotional content unrelated to the project.
- **Flash messages:** Controllers redirect with `->with('status', '...')`. The layout shows `session('status')` once; the value is removed from the session after the next request.
- **Alternative:** `@extends` / `@section` template inheritance, still supported by Blade.
- **Trade-off:** A single message type (`status`). A separate error style can be added when needed.

## 13. Registration does not log the user in

- **Status:** Accepted, to be reviewed
- **Decision:** After registration the user is redirected to the login page with a status message instead of being logged in automatically.
- **Reason:** Emails are not verified yet (`email_verified_at` is always empty). Logging in immediately would give access to anyone who registers with an address they do not own. Automatic login would also require a decision about the "remember me" cookie.
- **Alternative:** `Auth::login($user)` right after creation. Revisit when email verification is implemented.

## 14. Account management pages

- **Status:** Accepted
- **Decision:** Profile data (name, email) and password change are separate pages and routes: `account.edit` / `account.update` handled by `AccountController`, and `account.password.edit` / `account.password.update` handled by `PasswordController`. The user being edited is always the authenticated user (`$request->user()`); the request never carries a user identifier.
- **Reason:** Changing a password has a different security profile (it requires the current password), and a separate form keeps error messages apart. Taking the user from the session closes an insecure direct object reference: nobody can edit another account by sending its id.
- **Convention:** Controllers use `validated()` only. A field without a rule never reaches the model.

## 15. Password rules in one place

- **Status:** Accepted, temporary leniency outside production
- **Decision:** Password rules are defined once with `Password::defaults()` in `AppServiceProvider` (class `Illuminate\Validation\Rules\Password`; the `Password` facade belongs to password reset). Production requires at least 8 characters with mixed case and numbers. Other environments only require `min(2)` for faster development. `RegisterRequest` and `UpdatePasswordRequest` use the default rule. The login form checks the shape of the input only. This supersedes decision 11.
- **Reason:** One definition means registration and password change cannot drift apart, and the lenient branch is tied to the environment instead of being edited by hand.
- **Trade-off:** The strict rule never runs in development or in tests (`APP_ENV=testing`), so a dedicated test must force it. `uncompromised()` is deferred because it needs outbound network access.

## 16. Invalidating other sessions on password change

- **Status:** Accepted
- **Decision:** Authenticated routes are grouped under the `auth` and `auth.session` middleware. After a successful password update the controller calls `Auth::logoutOtherDevices()` with the new password.
- **Reason:** A password change should end the sessions of anyone else holding the account. `AuthenticateSession` stores a keyed digest (HMAC) of the password hash in each session and compares it on every request, so other sessions end at their next request. Calling the method after the update also keeps the current device's "remember me" cookie valid.
- **Trade-off:** Invalidation is lazy (old session rows remain until the device makes a request) and all-or-nothing (no per-device list). Every authenticated route must live inside the group.

---

## Pre-deployment checklist

- [ ] Confirm `APP_ENV=production` so the strict password rules of decision 15 apply, and remove the lenient non-production branch if it is no longer needed.
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false`. Debug pages expose internal details.
- [ ] Never run factories or seeders in production. `UserFactory` gives every user the password `password`.
- [ ] Run the whole test suite against MySQL (decision 2).
- [ ] Review the session cookie settings for HTTPS (secure cookie), against the official documentation.
- [ ] Review the "remember me" lifetime. In this installation the default is 576000 minutes (about 400 days).
- [ ] Add rate limiting to the login route (see Known gaps).
- [ ] Decide whether to encrypt sessions (`SESSION_ENCRYPT`). The password fingerprint stored in a session is a keyed digest, but session data is still readable by anyone with database access.
- [ ] If `uncompromised()` is adopted, check its behaviour when the Pwned Passwords service is unreachable, and keep network calls out of tests.
- [ ] Use a strong database password and never commit `.env`.

## Known gaps (planned)

- Login rate limiting (throttling failed attempts).
- Password reset and email verification (the `email_verified_at` column exists but is unused).
- Changing the email address should reset `email_verified_at` once email verification exists.
- Feature tests for registration, login, logout and route protection.

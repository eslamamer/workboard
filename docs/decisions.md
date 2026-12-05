# Architecture Decisions

This document records the main technical decisions of WorkBoard, with the reason
for each one and the conditions under which it should be reconsidered.

## 1. MySQL for the application, with a dedicated database user

- **Decision:** The application uses MySQL 8. It connects with a dedicated user
  (`workboard`) that only has privileges on the `workboard` database, not with `root`.
- **Reason:** MySQL is the intended production database. A dedicated user follows the
  principle of least privilege: a leaked `.env` file exposes one database instead of the
  whole server.
- **Alternative rejected:** SQLite for the application. It is simpler, but it differs from
  the production environment.

## 2. SQLite in memory for automated tests

- **Decision:** The test suite runs on an in-memory SQLite database. The setting lives in
  `phpunit.xml` and overrides the values in `.env` while tests run.
- **Reason:** Tests are fast and start from an empty database every time. They can never
  touch the development data stored in MySQL.
- **Trade-off:** SQLite does not behave exactly like MySQL (text search, collation,
  schema alterations), so a test can pass here and still fail in production.
- **Revisit:** Move the tests to MySQL before implementing search and filtering (Phase 4),
  before adding CI, or before deployment, whichever comes first.

## 3. No starter kit; authentication decision postponed

- **Decision:** The project was created without a starter kit. The authentication
  approach is decided at the start of Phase 1.
- **Reason:** The official starter kits add tools (such as Livewire) that are not part of
  the planned stack, and authentication is a core topic the developer needs to understand,
  not only use.
- **Alternatives for Phase 1:** manual authentication, an official starter kit, or Breeze
  if compatible with Laravel 13 (to be verified in the official documentation).

## 4. Laravel Boost removed

- **Decision:** Laravel Boost, installed automatically by the project installer, was removed
  together with the files it generated (agent guidelines, MCP configuration).
- **Reason:** It prepares the project for AI coding agents that write application code.
  The goal of this project is for the developer to write and understand the code, and
  extra tools without a clear need are avoided.
- **Reversible:** It can be added again later with `composer require laravel/boost --dev`.

## 5. Pest as the testing framework

- **Decision:** New tests are written with Pest. A `tests/Pest.php` file connects Feature
  tests to Laravel's `TestCase`.
- **Reason:** Pest was installed with the project and its syntax is short and readable,
  which suits a test suite that will grow. It runs on top of PHPUnit, so tests written in
  PHPUnit style (such as the two example tests) still work.
- **Alternative:** Plain PHPUnit. It remains available and may be used where convenient.

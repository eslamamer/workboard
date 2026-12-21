# WorkBoard

WorkBoard is a project and task management web application built with Laravel.
Users can create projects, add tasks to them, and track status, priority, and due dates from a dashboard.

> This is a learning and portfolio project, developed in stages.

## Tech Stack

- PHP 8.3
- Laravel 13
- MySQL 8
- Blade templates (Tailwind CSS and Alpine.js are planned for the UI)
- Pest for automated tests

## Project Status

**Phase 0 – Setup (done):** project created, database connected, repository initialized, documentation started.

**Phase 1 – Foundation (in progress):**

- Done: registration, login (with "remember me"), logout, protected dashboard page, shared layout, flash messages, account settings, password change with other sessions invalidated.
- Next: authentication tests, then Phase 2 (projects).

Later phases: projects (2), tasks (3), search and filtering (4), collaboration (5), advanced features (6), quality (7), deployment (8).

## Documentation

- [`docs/decisions.md`](docs/decisions.md): architecture decisions, the pre-deployment checklist and known gaps.

## Prerequisites

- PHP 8.3 with these extensions: `pdo_mysql` (application) and `pdo_sqlite` (tests)
- Composer
- Node.js and npm
- MySQL 8

On Ubuntu, the PHP extensions can be installed with:

```bash
sudo apt install php8.3-mysql php8.3-sqlite3
```

## Installation

1. Clone the repository and enter the folder:

```bash
git clone https://github.com/eslamamer/workboard.git
cd workboard
```

2. Install PHP and JavaScript dependencies:

```bash
composer install
npm install
```

3. Create the environment file and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

4. Create the MySQL database and a dedicated user (replace the password):

```sql
CREATE DATABASE workboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'workboard'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON workboard.* TO 'workboard'@'localhost';
FLUSH PRIVILEGES;
```

5. Open `.env` and set the database variables:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=workboard
DB_USERNAME=workboard
DB_PASSWORD=your_password
```

6. Run the migrations:

```bash
php artisan migrate
```

## Running the Application

```bash
npm run build
composer run dev
```

Then open http://localhost:8000.

## Running Tests

```bash
php artisan test
```

Tests run against an in-memory SQLite database (configured in `phpunit.xml`),
so your MySQL data is never touched.

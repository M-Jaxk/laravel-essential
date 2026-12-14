# Laravel Task Manager

A task-management web application built with Laravel 12, PHP 8.3+, MySQL, Blade, Tailwind CSS, and Alpine.js.

It supports:

- Creating, editing, completing, reopening, and deleting tasks
- Assigning tasks to projects
- Filtering tasks by project
- Reordering tasks with drag and drop
- Maintaining consecutive priority numbers within each project

## Project structure

```text
app/
├── Action/
│   ├── Project/
│   └── Task/
├── Contracts/
│   ├── BaseInterface.php
│   ├── ProjectInterface.php
│   └── TodoInterface.php
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
├── Policies/
├── Providers/
└── Repositories/
    ├── BaseRepository.php
    ├── ProjectRepository.php
    └── TodoRepository.php
bootstrap/       Application bootstrap and provider registration
config/          Framework and application configuration
database/
├── factories/   Model factories for tests and development
├── migrations/  Database schema changes
└── seeders/     Database seed data
public/          Web entry point and built frontend assets
resources/
├── css/         Frontend styles
├── js/          Frontend behavior
└── views/       Blade templates
routes/          Web and console route definitions
storage/         Runtime files, logs, cache, sessions, and uploads
tests/
├── Feature/     HTTP and application behavior tests
└── Unit/        Focused unit and architecture tests
```

### Application layer responsibilities

- **`app/Action`** — Implements application use cases, such as creating, updating, deleting, and reordering tasks. Actions coordinate business rules and transactions.
- **`app/Contracts`** — Defines repository interfaces. `BaseInterface` describes generic CRUD operations; `TodoInterface` and `ProjectInterface` extend it with model-specific operations.
- **`app/Http/Controllers`** — Handles HTTP requests and responses, delegating work to actions and repository contracts.
- **`app/Http/Requests`** — Validates and authorizes incoming request data.
- **`app/Models`** — Defines Eloquent models, relationships, and model-level casts.
- **`app/Policies`** — Holds authorization rules for application models.
- **`app/Providers`** — Registers application services and binds repository interfaces to their implementations in `AppServiceProvider`.
- **`app/Repositories`** — Implements data access. `BaseRepository` provides shared CRUD behavior; `TodoRepository` and `ProjectRepository` contain model-specific queries.

Controllers and actions depend on contracts rather than concrete repositories. For a new model, extend `BaseInterface`, add any model-specific methods, then implement the contract in a repository extending `BaseRepository` and register its binding in `AppServiceProvider`.

## Prerequisites

- PHP 8.3 or newer
- Composer 2
- Node.js 20 or newer
- npm
- MySQL 8 or newer
- Laravel Herd (optional, for macOS local development)

## Local setup

### With Laravel Herd

1. Create the local database:

   ```sql
   CREATE DATABASE tasks_management
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;
   ```

2. From the project directory, install the dependencies and create the environment file:

   ```bash
   cp .env.example .env
   composer install
   npm ci
   php artisan key:generate
   ```

3. Update `.env` with the database credentials:

   ```dotenv
   APP_URL=http://task-management.test

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tasks_management
   DB_USERNAME=your_mysql_username
   DB_PASSWORD=your_mysql_password
   ```

4. Run migrations:

   ```bash
   php artisan migrate
   ```

5. Link the project to Herd and start the local development processes:

   ```bash
   herd link task-management
   composer run dev
   ```

   Open `http://task-management.test`, or use the domain displayed by Herd. `composer run dev` starts the Laravel server, queue listener, log viewer, and Vite. Build assets once with `npm run build` instead of running the development processes.

### With the Laravel development server

After completing the environment and database setup above, run:

```bash
php artisan migrate
composer run dev
```

Then open `http://127.0.0.1:8000`.

To stop the combined development processes, press `Ctrl+C`.

## Configuration

The default application configuration uses database-backed sessions, queues, and cache. The application requires access to write to `storage/` and `bootstrap/cache/`.

For a minimal local setup that does not need external queue or cache services, keep the `.env.example` database settings or override the session, cache, and queue drivers in `.env` as appropriate.

## Tests and code quality

Run all configured checks from the project root:

```bash
XDEBUG_MODE=coverage composer test
```

This runs the type-coverage check, Rector dry run, Pint style check, unit tests, and PHPStan analysis.
The unit-test check requires at least 50% code coverage. If Xdebug is your coverage driver, enable its coverage mode when running the full checks:

```bash
XDEBUG_MODE=coverage composer test
```

In PowerShell, set `$env:XDEBUG_MODE = "coverage"` before running `composer test`.

Run the full Laravel/Pest test suite:

```bash
php artisan test
```

Run only the architecture tests:

```bash
php artisan test tests/Unit/ArchTest.php
```

Run an individual check:

```bash
composer test:unit
composer test:type-coverage
composer test:lint
composer test:rector
composer test:types
```

The `test:*` scripts check for issues without applying code changes. To apply formatting or Rector changes, run:

```bash
composer lint
composer rector
```

Tests use the project's test database configuration; the normal test suite does not require the MySQL development database.

## Production deployment

The following commands use a Unix-like server. Run them from the project root.

> **Security note:** This application does not currently include authentication or per-user authorization. Keep it behind trusted access controls, or add authentication and authorization before exposing it publicly.

1. Provision PHP 8.3+, Composer, Node.js/npm, and MySQL. Create a database and database user for the application.

2. Deploy the source and install production dependencies:

   ```bash
   cp .env.example .env
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci
   npm run build
   ```

   Set these values in `.env` before generating or using the application key:

   ```dotenv
   APP_NAME="Laravel Task Manager"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tasks.example.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tasks_management
   DB_USERNAME=production_database_user
   DB_PASSWORD=secure_database_password
   ```

   Generate the application key and then continue:

   ```bash
   php artisan key:generate
   ```

3. Cache Laravel configuration and run migrations:

   ```bash
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   ```

4. Configure the web server:

   - Set the document root to `public/`.
   - Allow PHP to execute the Laravel front controller.
   - Allow PHP to write to `storage/` and `bootstrap/cache/`.
   - Enable HTTPS and redirect HTTP traffic to HTTPS.
   - Keep `.env`, `app/`, `routes/`, `storage/`, and `vendor/` outside the public web root.

   Example Apache/Nginx deployments should follow Laravel's standard public-directory document-root configuration.

5. After deploying an update, rebuild assets and refresh the application caches:

   ```bash
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci
   npm run build
   php artisan migrate --force
   php artisan optimize
   php artisan queue:restart
   ```

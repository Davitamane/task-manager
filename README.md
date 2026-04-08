# Task Manager

Simple Laravel 13 task manager with authentication, multilingual task fields (English/Georgian), sorting/filtering, and old-task cleanup.

## Features

- Email/password authentication with session login/logout
- Task CRUD (create, list, details, edit, delete)
- Multilingual fields for `title` and `description` (`en`, `ka`)
- Sorting by `created_at` or `due_date`
- Filter to view overdue tasks
- One-click delete for old tasks (`due_date` before today)
- Locale switching endpoint for UI language

## Tech Stack

- PHP `^8.3`
- Laravel `^13.0`
- Vite + Tailwind CSS 4
- SQLite/MySQL/PostgreSQL (Laravel-supported databases)
- `spatie/laravel-translatable` for translatable task fields

## Project Structure

- `app/Http/Controllers/AuthController.php` - login/logout flow
- `app/Http/Controllers/TaskController.php` - task CRUD and filtering/sorting
- `app/Http/Requests/` - request validation (`LoginRequest`, `TaskRequest`)
- `app/Models/Task.php` - task model with casted translatable arrays
- `routes/web.php` - web routes and middleware groups
- `database/seeders/` - demo user and seeded task data

## Prerequisites

- PHP 8.3+
- Composer
- Node.js 20+ and npm
- A database configured in `.env`

## Installation

1) Clone repository and enter the project:

```bash
git clone <your-repo-url>
cd task-manager
```

2) Install dependencies:

```bash
composer install
npm install
```

3) Create environment file and app key:

```bash
cp .env.example .env
php artisan key:generate
```

4) Configure database in `.env`, then run migrations and seeders:

```bash
php artisan migrate --seed
```

5) Start development servers:

```bash
composer run dev
```

This starts Laravel, queue listener, pail logs, and Vite concurrently.

## Quick Setup (Single Command)

You can also run the predefined setup script:

```bash
composer run setup
```

## Default Seeded User

After running `php artisan migrate --seed`, you can log in with:

- Email: `davita@gmail.com`
- Password: `davita`

## Useful Commands

- Run tests:

```bash
composer run test
```

- Build frontend assets:

```bash
npm run build
```

- Start Laravel only:

```bash
php artisan serve
```

## Main Routes

- `GET /` - redirects to login or dashboard
- `GET /login` / `POST /login` - authentication
- `POST /logout` - logout
- `GET /dashboard` - list tasks
- `POST /dashboard` - create task
- `POST /dashboard/delete-old` - remove overdue tasks
- `GET /dashboard/{task}` - show task
- `GET /dashboard/{task}/edit` - edit form
- `PUT /dashboard/{task}` - update task
- `DELETE /dashboard/{task}` - delete task
- `POST /locale` - switch locale

## Notes

- Task validation enforces language-specific character rules:
  - English fields accept Latin letters/numbers/punctuation
  - Georgian fields accept Georgian letters/numbers/punctuation
- Task list pagination is set to 10 items per page.

## License

This project is licensed under the [MIT license](https://opensource.org/licenses/MIT).

# RTI Task Assignment Application

A simple PHP MVC-based Task Management API and frontend.

## Features
- RESTful API for managing tasks (CRUD)
- MVC structure (Controllers, Models, Views)
- MySQL database support
- PHPUnit tests with isolated test database
- Bootstrap-powered frontend (in `frontend/`)

## Requirements
- PHP 8.3+
- Composer
- MySQL

## Setup

1. **Clone the repository**

2. **Install dependencies**
```
composer install
```

3. **Configure environment**
- Copy `.env.example` to `.env` and edit DB credentials as needed.
- Ensure you have two databases:
  - Main: `rti_task_assignment`
  - Test: `rti_task_assignment_test`

4. **Run migrations**
```
php migrate.php
```

5. **Start the server**
```
php -S localhost:8000 -t public
```
Visit [http://localhost:8000] to CRUD tasks.

## Running Tests
```
./vendor/bin/phpunit
```
- Tests will run against the `rti_task_assignment_test` database.

## Directory Structure
```
├── bootstrap/         # App bootstrap
├── config/            # Configuration files
├── frontend/          # HTML/JS frontend
├── migrations/        # SQL migrations
├── public/            # Public entry (index.php)
├── src/               # MVC source code
├── tests/             # PHPUnit tests
├── .env               # Environment variables
├── composer.json      # Composer config
```

## API Endpoints
- `GET /api/tasks` - List tasks
- `POST /api/tasks` - Create task
- `GET /api/tasks/{id}` - Get task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task

---

For any issues, please check your `.env` and database setup first.

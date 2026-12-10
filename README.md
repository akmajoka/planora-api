# Planora API

Laravel 13 API with Sanctum bearer token authentication and MySQL persistence.

## Requirements and setup

Requires PHP 8.3+, Composer, and MySQL 8+. Create a database named task_manager and configure .env with APP_NAME=Planora, APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8000, DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=task_manager, DB_USERNAME=root, and DB_PASSWORD.

    composer install
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

The checked-in `.env.example` uses MySQL defaults. For local development, set `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://127.0.0.1:8000`, and the local MySQL host, port, database, and user in `.env`.

## Demo users

Admin: admin@example.com / Admin123!

User: user@example.com / User123!

These demo passwords are for local use only. Change them before deployment. Registrations through /api/register are always assigned the user role.

## Routes

All authenticated routes use Authorization: Bearer <token>. Success responses use a data envelope.

- POST /api/register and POST /api/login are public.
- POST /api/logout requires authentication.
- GET /api/projects lists accessible projects. POST, PATCH, and DELETE /api/projects require Admin.
- GET /api/projects/{id} returns project details and accessible tasks.
- GET /api/tasks lists all tasks for Admins or assigned tasks for Users.
- POST /api/tasks creates an assigned task and requires Admin.
- PATCH /api/tasks/{id} updates status. Users may set IN_PROGRESS or DONE; Admins can manage normal task statuses and close OVERDUE tasks.
- PUT /api/tasks/{id} updates task details and requires Admin.
- POST /api/tasks/{id}/timer/start and /api/tasks/{id}/timer/stop track actual task time.
- GET /api/users lists assignable accounts for Admins.

## Bluehost shared hosting

Use cPanel Git Version Control with the repository path `~/planora-api`, outside `public_html`. The subdomain `api.sixwallproperties.online` uses `public_html/api-sixwallproperties-online` as its document root. The checked-in `.cpanel.yml` deploys only the contents of Laravel's `public/` directory there; the application source, `.env`, and database stay outside the public document root.

After cloning the repository on Bluehost, create `.env` from `.env.example`, enter the full cPanel MySQL database name and username, set the database host and a strong password, then run:

    cd ~/planora-api
    php "$HOME/bin/composer" install --no-dev --optimize-autoloader
    php artisan key:generate
    php artisan migrate --seed --force

In cPanel Git Version Control, pull the desired commit and use Deploy HEAD Commit. Do not upload `.env` to a public repository.

## Django overdue worker

The adjacent Django worker accesses the same MySQL tasks table. Run its mark_overdue command on a schedule. It does not own or migrate this table.

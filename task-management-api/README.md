# Task management API

A Laravel 12 API for assigning work, changing task status and recovering deleted tasks. Users and administrators have separate routes and JWT authentication. The [Task module](Modules/Task) contains the controllers, validation rules, persistence code and tests.

## Run locally

Use PHP 8.2 or later with PDO MySQL, Composer 2 and a dedicated MySQL database. Run commands from this directory. Copy `.env.example` to `.env` and set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD`. For a single local process, set `QUEUE_CONNECTION=sync`.

```sh
composer install
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan db:seed --class='Modules\Admin\database\seeders\AdminDatabaseSeeder'
php artisan db:seed --class='Modules\User\database\seeders\UserDatabaseSeeder'
php artisan serve
```

The seed commands are optional and intended for an empty development database. Run them in order. The [user seeder](Modules/User/database/seeders/UserDatabaseSeeder.php) also creates sample tasks that reference both users and administrators.

## Try a task

Import the [Postman collection](postman-collection.json) and use `http://127.0.0.1:8000/api/user/v1` as the user API base. Sign in with `POST /auth/login`. Send `Accept: application/json` and `Authorization: Bearer <token>` on task requests.

Send this JSON to `POST /tasks` with an existing user ID and a future date.

```json
{
  "title": "Check the invoice export",
  "assignable_id": 1,
  "due_date": "2030-06-30"
}
```

The [request validator](Modules/Task/App/Http/Requests/Api/Task/StoreTaskRequest.php) fills in the creator and updater from the signed-in account. It rejects due dates on or before today with HTTP 422.

| Action | Method and path |
| --- | --- |
| List tasks | `GET /tasks` |
| Change status | `PATCH /tasks/{id}/status` |
| Move to trash | `DELETE /tasks/{id}` |
| Inspect trash | `GET /tasks/trashed` |
| Restore a task | `POST /tasks/restore/{id}` |

## Verify the API

Use `php artisan route:list --path=api` to compare [user](Modules/Task/routes/api.php) and [admin](Modules/Task/routes/admin-api.php) routes. Configure a separate test database before running `php artisan test Modules/Task/tests`.

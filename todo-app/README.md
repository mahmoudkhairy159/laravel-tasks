# Personal to-do list

A Laravel 10 app for organizing tasks into categories, tracking progress and scheduling email reminders. Search by title or description and filter by priority or status. Each user can update their profile, photo and password.

[Dashboard](screenshots/dashboard.jpg) · [Create a task](screenshots/create-task.jpg) · [Task filters](screenshots/task-filteration.jpg) · [Categories](screenshots/task-categories.jpg) · [Reminder email](screenshots/task-reminder-mail.jpg)

## Run locally

Use PHP 8.2 or 8.3 with the MySQL and ZIP extensions, Composer and an empty MySQL database. Run these commands from this folder on first setup.

```sh
php -r "copy('.env.example', '.env');"
composer install
php artisan key:generate
```

Set `APP_URL=http://127.0.0.1:8000` and the `DB_*` values in `.env`. For local email previews, set `MAIL_MAILER=log` and supply a valid `MAIL_FROM_ADDRESS`.

```sh
php artisan migrate
php artisan storage:link
php artisan serve
```

[Create an account](http://127.0.0.1:8000/user/register), then open [Categories](http://127.0.0.1:8000/user/categories) to add a category. Create a task in [Tasks](http://127.0.0.1:8000/user/tasks), set its priority and check that the filters return it. For sample accounts, categories and tasks, run `php artisan db:seed` on a fresh local database before registering.

## Check reminders

Run `php artisan schedule:work` in a second terminal. Set a task's reminder a few minutes ahead and check `storage/logs` for the email when using the log mailer.

The [reminder command](app/Console/Commands/SendTaskReminders.php) runs every minute. It selects unsent reminders between now and five minutes ahead, then records `reminder_sent_at` after sending. A reminder can arrive up to five minutes early. Past reminders are skipped if the scheduler was offline. For a single check, run `php artisan tasks:send-reminders`.

## Optional Google sign-in

Set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` and `GOOGLE_REDIRECT_URL` in `.env`. Register the same callback URL with the OAuth provider, for example `http://127.0.0.1:8000/google/callback`. Email and password registration works independently.

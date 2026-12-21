# Laravel and native PHP tasks

Four Laravel applications and one standalone PHP project. Each folder includes a setup guide and a workflow to try.

| Project | Framework | What to try |
| --- | --- | --- |
| [Task management API](task-management-api/README.md) | Laravel 12 | Sign in with JWT, assign a task, change its status and restore it from the trash. |
| [Daftra e-commerce](daftra-ecommerce/README.md) | Laravel 10 | Follow a purchase from the product catalog through cart validation and checkout using Postman. |
| [Real-time dashboard](realtime-dashboard/README.md) | Laravel 10 | Register a user in a second browser and watch the admin dashboard receive a WebSocket notification. |
| [Personal to-do list](todo-app/README.md) | Laravel 10 | Organize tasks by category, filter by priority and test scheduled email reminders. [View screenshots](todo-app/screenshots) |
| [GitHub repository explorer](native-php-github-explorer/README.md) | Native PHP | Filter public repositories by language, creation date and star count. |

## Start here

For a quick start with just PHP, run `php -S 127.0.0.1:8080 -t native-php-github-explorer` from the repository root and open [the explorer](http://127.0.0.1:8080/).

For the Laravel projects, use PHP 8.2, Composer 2 and MySQL. The real-time dashboard also uses Node.js and npm. For example, to explore checkout, clone the collection and enter the e-commerce project.

```sh
git clone https://github.com/mahmoudkhairy159/laravel-tasks.git
cd laravel-tasks/daftra-ecommerce
```

Follow the [checkout guide](daftra-ecommerce/README.md) to configure the database and run the API. The [assignment brief](daftra-ecommerce/assignment.pdf) is included alongside the implementation.

> [!IMPORTANT]
> Give each Laravel application its own empty database and local `.env`. Generate a separate application key for each. Keep demo accounts local and use a separate database for automated tests.

## Running more than one project

The guides assume one server at `http://127.0.0.1:8000`. For a second application, run `php artisan serve --port=8001` in its folder and update its `APP_URL` and API client URLs. Give browser apps different `SESSION_COOKIE` names when sharing a hostname.

## Source inventory

This collection imports working snapshots into one Git history. The three local imports include edits present in their working folders. Their configured GitHub remotes returned 404 during import.

| Original project | Collection folder | Source |
| --- | --- | --- |
| `Advanced-Task-Management-API-Task` | [task-management-api](task-management-api) | Local copy based on `4f29ce1` |
| `e-commerce-system-daftra-task` | [daftra-ecommerce](daftra-ecommerce) | Original Daftra commit `dbb32a4` and the local PDF |
| `laravel_real_time_app_task` | [realtime-dashboard](realtime-dashboard) | Local copy based on `47814d9` |
| `Laravel_TO_Do_Application_Task` | [todo-app](todo-app) | Local copy based on `b3828f8` |
| Native PHP API integration | [native-php-github-explorer](native-php-github-explorer) | [Imported snapshot](https://github.com/mahmoudkhairy159/laravel-tasks/tree/fff02681594d7a01aa413fa67065774589ff7c15/native-php-github-explorer) |

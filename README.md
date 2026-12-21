# Laravel tasks

Four independent Laravel applications. Each folder has its own Composer lockfile, environment settings, migrations and setup guide. Choose one project and run its commands from that folder.

| Project | Framework | What to try |
| --- | --- | --- |
| [Task management API](task-management-api/README.md) | Laravel 12 | Sign in with JWT, assign a task, change its status and restore it from the trash. |
| [Daftra e-commerce](daftra-ecommerce/README.md) | Laravel 10 | Follow a purchase from the product catalog through cart validation and checkout using Postman. |
| [Real-time dashboard](realtime-dashboard/README.md) | Laravel 10 | Register a user in a second browser and watch the admin dashboard receive a WebSocket notification. |
| [Personal to-do list](todo-app/README.md) | Laravel 10 | Organize tasks by category, filter by priority and test scheduled email reminders. [View screenshots](todo-app/screenshots) |

## Start here

Use PHP 8.2, Composer 2 and MySQL as a starting point. The real-time dashboard also uses Node.js and npm. For example, to explore checkout, clone the collection and enter the e-commerce project.

```sh
git clone https://github.com/mahmoudkhairy159/laravel-tasks.git
cd laravel-tasks/daftra-ecommerce
```

Follow the [checkout guide](daftra-ecommerce/README.md) to configure the database and run the API. The [assignment brief](daftra-ecommerce/assignment.pdf) is included alongside the implementation.

> [!IMPORTANT]
> Give each application its own empty database and local `.env`. Generate a separate application key for each. Keep demo accounts local and use a separate database for automated tests.

## Running more than one project

The guides assume one server at `http://127.0.0.1:8000`. For a second application, run `php artisan serve --port=8001` in its folder and update its `APP_URL` and API client URLs. Give browser apps different `SESSION_COOKIE` names when sharing a hostname.

## Source inventory

This collection imports working snapshots into one Git history. The three local imports include edits present in their working folders. Their configured GitHub remotes returned 404 during import.

| Original folder in `5-Tasks` | Collection folder | Source |
| --- | --- | --- |
| `Advanced-Task-Management-API-Task` | [task-management-api](task-management-api) | Local copy based on `4f29ce1` |
| `e-commerce-system-daftra-task` | [daftra-ecommerce](daftra-ecommerce) | [GitHub source at dbb32a4](https://github.com/mahmoudkhairy159/e-commerce-system-daftra-task/tree/dbb32a451a346537a24330b5012bc6ba3dc79fbd) and the local PDF |
| `laravel_real_time_app_task` | [realtime-dashboard](realtime-dashboard) | Local copy based on `47814d9` |
| `Laravel_TO_Do_Application_Task` | [todo-app](todo-app) | Local copy based on `b3828f8` |

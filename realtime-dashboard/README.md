# Real-time registration dashboard

When someone registers, Laravel stores a notification for each administrator and broadcasts the event to a private channel. The dashboard uses Laravel Echo to update the notification list and unread count. A separate presence channel reports admin arrivals and departures in the browser console.

## Run locally

Use PHP 8.2 or 8.3, Composer, MySQL, Node.js and npm. Start in this folder with an empty database reserved for this app.

```sh
php -r "copy('.env.example', '.env');"
composer install
php artisan key:generate
```

Set the database connection in `.env`. For the bundled BeyondCode WebSocket server, use the following local settings. Replace both placeholders with unique local values. Keep the existing `VITE_PUSHER_*` references so the browser uses the same host, port and key.

```dotenv
BROADCAST_DRIVER=pusher
QUEUE_CONNECTION=sync
PUSHER_APP_ID=1
PUSHER_APP_KEY=your-local-key
PUSHER_APP_SECRET=your-local-secret
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

Review the demo login in [AdminSeeder](database/seeders/AdminSeeder.php) before seeding. Keep these accounts local.

```sh
php artisan migrate --seed
npm ci
npm run build
```

Run `php artisan websockets:serve --host=127.0.0.1` and `php artisan serve` in separate terminals. Rebuild the assets after changing any Vite settings.

## Check the notification flow

1. Sign in at [admin login](http://127.0.0.1:8000/admin/login) using the seeded admin. Leave the dashboard open.
2. Open [registration](http://127.0.0.1:8000/register) in a separate browser profile and create a user.
3. Check the admin notification count and look for the new user's name. Refresh to check persistence. The admin can mark all notifications as read or clear the list.

If an alert appears only after refreshing, check the WebSocket connection on port 6001 and the admin session used by `/broadcasting/auth`. The [event](app/Events/NewUserRegistered.php), [channel rules](routes/channels.php) and [Echo listener](resources/js/bootstrap.js) show the full delivery path. With an asynchronous queue, also run `php artisan queue:work`.

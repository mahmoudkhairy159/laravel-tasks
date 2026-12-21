# Daftra e-commerce API

This Laravel 10 backend implements the [Daftra assignment](assignment.pdf). Customers browse a multilingual catalog, add products to a cart and place orders. Administrators manage categories, products, shipping methods and order status. Each domain has its own [Laravel module](Modules).

## Run locally

Use PHP 8.2 or later with PDO MySQL, Composer 2 and an empty MySQL database dedicated to this project. From this directory, copy `.env.example` to `.env` and configure `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD`. For local use, set `CACHE_DRIVER=file` and `QUEUE_CONNECTION=sync`.

```sh
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class='Modules\Admin\Database\Seeders\AdminDatabaseSeeder'
php artisan storage:link
php artisan serve
```

The optional [admin seeder](Modules/Admin/Database/Seeders/AdminDatabaseSeeder.php) creates roles, accounts, categories, products and shipping methods. Use it only in a development database. The root database seeder is empty.

## Walk through checkout

Import the [customer collection](Users%20APIs.postman_collection.json) or [admin collection](Admin%20Dashboard.postman_collection.json) into Postman. Point requests at `http://127.0.0.1:8000`. Customer routes below are relative to `/api/user/v1`. Send `Accept: application/json` and use the Sanctum bearer token for authenticated requests.

1. Sign in through `POST /auth/login` and set `Authorization: Bearer <token>`.
2. Browse `GET /products` and pick an in-stock product.
3. Send `{"product_id": 1, "quantity": 2}` to `POST /cart/cart-products`, substituting the product ID. Check the result with `GET /cart/cart-products`.
4. Find or create a delivery address through `/user-addresses`. Choose a method from `GET /shipping-methods`.
5. Send the selected IDs to `POST /orders` and check `GET /orders` for the new order.

```json
{
  "user_address_id": 1,
  "shipping_method_id": 1
}
```

## Check a rejected request

The [cart validator](Modules/Cart/Http/Requests/Api/Cart/AddToCartRequest.php) checks stock. The [checkout validator](Modules/Order/Http/Requests/Api/Order/StoreOrderWithValidationRequest.php) checks the address, shipping method and cart before the [order controller](Modules/Order/Http/Controllers/Api/OrderController.php) starts a purchase. Run `php artisan route:list --path=api` to inspect the registered customer and administrator endpoints.

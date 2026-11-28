# Laravel Modular Architecture

Catalog and Reviews demonstrate how to organize features inside one Laravel application. Each module owns its endpoints, services, data, and tests. Both share one configuration bootstrap, process, database connection, and deployment.

## Features

- List Catalog products and list or create Reviews for an existing product.
- Register module-owned routes, configuration, migrations, and tests through native Laravel providers.

## Setup

Use PHP 8.4.1 or later, Composer, and PDO SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate
mkdir -p database
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class='Modules\Catalog\Database\Seeders\CatalogSeeder'
php artisan serve --host=127.0.0.1
```

The seed creates Cloudberry Desk Lamp and Cedar Sketchbook. The demo API is open for local use.

## Folder structure

```text
bootstrap/providers.php        Explicit module registration
Modules/
  Catalog/
    CatalogServiceProvider.php
    Contracts/ProductLookup.php
    Http/
    Models/
    Services/
    config/  routes/  database/migrations/  tests/
    Database/Seeders/
  Reviews/
    ReviewsServiceProvider.php
    Http/
    Models/
    Services/
    config/  routes/  database/migrations/  tests/
```

## Registration and lifecycle

Composer autoloads the `Modules\` namespace. The Laravel application registers both module providers from `bootstrap/providers.php`. Each provider's `register()` merges its own namespaced configuration. Catalog also binds `ProductLookup` to `CatalogQuery` here. After registration, each provider's `boot()` loads that module's API routes and migration paths. The API group and URL prefixes are defined in the module route files.

The upstream `nwidart/laravel-modules` 13.x release line targets Laravel 13. Package downloads were unavailable when this demo was built, so the example uses Laravel's native providers and explicit registration. This keeps module wiring visible and reproducible with the locked dependencies. [Upstream compatibility matrix](https://packagist.org/packages/nwidart/laravel-modules#readme)

## Cross-module communication

```mermaid
flowchart LR
    subgraph App[Single Laravel application]
        Catalog[Catalog services] --> CatalogData[(Catalog table)]
        Reviews[Reviews service] --> ReviewData[(Reviews table)]
        Reviews --> Lookup[Catalog ProductLookup contract]
        Lookup --> Catalog
    end
```

Reviews receives Catalog's `ProductLookup` contract through constructor injection and checks product existence before listing or creating a review. Reviews owns its model and table and can use a fake catalog lookup in tests. Catalog has no dependency on Reviews.

A product ID is the only cross-module data passed here. The schema deliberately lets each module own its own table independently. The seeded Catalog has no product deletion workflow. If deletion becomes a feature, the app will need an explicit policy for orphaned reviews or a shared database constraint.

## API examples

| Method | Path | Result |
| --- | --- | --- |
| GET | `/api/catalog/products` | Paginated products |
| GET | `/api/reviews/products/{product}/reviews` | Paginated reviews for an existing product |
| POST | `/api/reviews/products/{product}/reviews` | `201` with the created review |

```bash
curl -s 'http://127.0.0.1:8000/api/catalog/products?page=1'
curl -i http://127.0.0.1:8000/api/reviews/products/1/reviews \
  -H 'Content-Type: application/json' \
  -d '{"rating":4,"comment":"The light makes sketching easier."}'
curl -s http://127.0.0.1:8000/api/reviews/products/1/reviews
```

Reviews accept a JSON integer rating from 1 through 5 and a comment of up to 500 characters. Invalid input returns `422` with validation details. An unknown product returns `404` with code `product_not_found`.

## Tests

```bash
composer test
vendor/bin/phpunit --testsuite Catalog
vendor/bin/phpunit --testsuite Reviews
```

The suites use in-memory SQLite. They exercise route registration, provider bindings, API behavior, service configuration, error responses, and storage isolation.

## Advantages and trade-offs

Feature ownership makes it easier to locate related code and to test a boundary without carrying the adjacent feature's storage into the test. A contract adds an explicit dependency and a place to manage changes. Each module still adds folders and provider wiring, the modules share the same deployment and database availability, and their boundaries depend on keeping imports disciplined.

For an application with one small feature or a handful of closely related routes, Laravel's standard application layout is usually simpler. Introduce module boundaries when features have distinct responsibilities and enough code to benefit from independent ownership.

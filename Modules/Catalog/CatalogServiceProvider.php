<?php

namespace Modules\Catalog;

use Illuminate\Support\ServiceProvider;
use Modules\Catalog\Contracts\ProductLookup;
use Modules\Catalog\Services\CatalogQuery;

final class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/catalog.php', 'catalog');
        $this->app->bind(ProductLookup::class, CatalogQuery::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}

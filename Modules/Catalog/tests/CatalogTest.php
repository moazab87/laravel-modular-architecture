<?php

namespace Modules\Catalog\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Modules\Catalog\Contracts\ProductLookup;
use Modules\Catalog\Database\Seeders\CatalogSeeder;
use Modules\Catalog\Services\CatalogQuery;

final class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_provider_registers_its_route_and_container_binding(): void
    {
        $this->seed(CatalogSeeder::class);
        $catalog = $this->app->make(ProductLookup::class);

        $this->assertInstanceOf(CatalogQuery::class, $catalog);
        $this->assertTrue($catalog->exists(1));
        $this->assertFalse($catalog->exists(99));
        $this->assertSame('/api/catalog/products', route('catalog.products.index', absolute: false));
        $this->assertContains('api', Route::getRoutes()->getByName('catalog.products.index')->middleware());

        $this->getJson('/api/catalog/products')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Cloudberry Desk Lamp')
            ->assertJsonCount(2, 'data');
    }

    public function test_catalog_pagination_uses_its_config_and_works_without_reviews_storage(): void
    {
        $this->seed(CatalogSeeder::class);
        config(['catalog.per_page' => 1]);
        Schema::drop('product_reviews');

        $this->getJson('/api/catalog/products?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Cedar Sketchbook')
            ->assertJsonPath('per_page', 1);

        $this->assertSame(5, config('reviews.per_page'));
    }
}

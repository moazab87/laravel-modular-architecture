<?php

namespace Modules\Reviews\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Modules\Catalog\Contracts\ProductLookup;
use Modules\Catalog\Database\Seeders\CatalogSeeder;
use Modules\Reviews\Services\ReviewService;

final class ReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_module_routes_register_and_create_and_list_reviews_for_the_chosen_product(): void
    {
        $this->seed(CatalogSeeder::class);

        $uri = route('reviews.store', ['product' => 1], absolute: false);
        $this->assertSame('/api/reviews/products/1/reviews', $uri);
        $this->assertContains('api', Route::getRoutes()->getByName('reviews.index')->middleware());

        $payload = ['rating' => 4, 'comment' => 'The light makes sketching easier.'];
        $this->postJson($uri, $payload + ['product_id' => 2])
            ->assertCreated()
            ->assertJsonPath('data.product_id', 1)
            ->assertJsonPath('data.rating', 4);
        $this->assertDatabaseHas('product_reviews', ['product_id' => 1] + $payload);
        $this->getJson($uri)->assertOk()->assertJsonPath('data.0.comment', $payload['comment']);
        $this->getJson('/api/reviews/products/2/reviews')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_review_service_only_needs_the_catalog_contract(): void
    {
        Schema::drop('catalog_products');
        $lookup = $this->createMock(ProductLookup::class);
        $lookup->expects($this->exactly(3))->method('exists')->with(42)->willReturn(true);
        $this->app->instance(ProductLookup::class, $lookup);
        config(['reviews.per_page' => 1]);
        $reviews = $this->app->make(ReviewService::class);

        $reviews->create(42, 5, 'First fictional review.');
        $latest = $reviews->create(42, 3, 'Second fictional review.');

        $page = $reviews->listFor(42);
        $this->assertSame(1, $page->perPage());
        $this->assertSame(2, $page->total());
        $this->assertTrue($latest->is($page->items()[0]));
        $this->assertSame(10, config('catalog.per_page'));
    }

    public function test_unknown_catalog_products_return_404_without_writing(): void
    {
        $uri = '/api/reviews/products/99/reviews';
        $this->getJson($uri)->assertNotFound()->assertJsonPath('code', 'product_not_found');
        $this->postJson($uri, ['rating' => 4, 'comment' => 'A fixture.'])
            ->assertNotFound()->assertJsonPath('code', 'product_not_found');
        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_invalid_input_returns_json_and_leaves_storage_untouched(): void
    {
        $this->post('/api/reviews/products/1/reviews', ['rating' => 6])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating', 'comment']);

        $this->postJson('/api/reviews/products/1/reviews?rating=4&comment=Query-only')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating', 'comment']);

        $this->getJson('/api/reviews/products/0/reviews')->assertNotFound();
        $this->assertDatabaseCount('product_reviews', 0);
    }
}

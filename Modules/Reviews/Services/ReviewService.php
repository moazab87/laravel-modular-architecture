<?php

namespace Modules\Reviews\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Catalog\Contracts\ProductLookup;
use Modules\Reviews\Models\Review;

final class ReviewService
{
    public function __construct(private readonly ProductLookup $products) {}

    public function listFor(int $productId): LengthAwarePaginator
    {
        $this->requireProduct($productId);

        return Review::query()
            ->where('product_id', $productId)
            ->orderByDesc('id')
            ->paginate(config('reviews.per_page'));
    }

    public function create(int $productId, int $rating, string $comment): Review
    {
        $this->requireProduct($productId);

        return Review::query()->create([
            'product_id' => $productId,
            'rating' => $rating,
            'comment' => $comment,
        ]);
    }

    private function requireProduct(int $productId): void
    {
        if (! $this->products->exists($productId)) {
            throw new UnknownProduct;
        }
    }
}

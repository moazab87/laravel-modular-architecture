<?php

namespace Modules\Catalog\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Catalog\Contracts\ProductLookup;
use Modules\Catalog\Models\Product;

final class CatalogQuery implements ProductLookup
{
    public function list(): LengthAwarePaginator
    {
        return Product::query()->orderBy('id')->paginate(config('catalog.per_page'), ['id', 'name']);
    }

    public function exists(int $productId): bool
    {
        return Product::query()->whereKey($productId)->exists();
    }
}

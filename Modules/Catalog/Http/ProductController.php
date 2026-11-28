<?php

namespace Modules\Catalog\Http;

use Illuminate\Http\JsonResponse;
use Modules\Catalog\Services\CatalogQuery;

final class ProductController
{
    public function __construct(private readonly CatalogQuery $catalog) {}

    public function index(): JsonResponse
    {
        return response()->json($this->catalog->list());
    }
}

<?php

namespace Modules\Reviews\Services;

use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\JsonResponse;
use RuntimeException;

final class UnknownProduct extends RuntimeException implements ShouldntReport
{
    public function render(): JsonResponse
    {
        return response()->json([
            'message' => 'The product does not exist.',
            'code' => 'product_not_found',
        ], 404);
    }
}

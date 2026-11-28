<?php

namespace Modules\Reviews\Http;

use Illuminate\Http\JsonResponse;
use Modules\Reviews\Services\ReviewService;

final class ReviewController
{
    public function __construct(private readonly ReviewService $reviews) {}

    public function index(int $product): JsonResponse
    {
        return response()->json($this->reviews->listFor($product));
    }

    public function store(StoreReviewRequest $request, int $product): JsonResponse
    {
        $input = $request->validated();
        $review = $this->reviews->create($product, $input['rating'], $input['comment']);

        return response()->json(['data' => $review], 201);
    }
}

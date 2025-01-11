<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIdRequest;
use App\Http\Resources\ProductDetailsResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{

    public function show(ProductIdRequest $productIdRequest): JsonResponse
    {
        $product = Product::with(['store', 'category', 'options'])->find($productIdRequest->product_id);
        return response()->json([
            'product' => new ProductDetailsResource($product),
            'status' => true,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIdRequest;
use App\Http\Resources\ProductDetailsResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{

    public function index($category_id): JsonResponse
    {
        $products = Product::query()->where('category_id',$category_id)->get();//show the products of a specific category
        return response()->json([
            'products'=>ProductResource::collection($products),
            'status'=>true
        ]);
    }


    public function show(ProductIdRequest $productIdRequest): JsonResponse
    {
        $product = Product::with(['store', 'category', 'options'])->find($productIdRequest->product_id);
        return response()->json([
            'product' => new ProductDetailsResource($product),
            'status' => true,
        ]);
    }
}

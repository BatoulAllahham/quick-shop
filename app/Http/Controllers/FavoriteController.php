<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteProductRequest;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\ProductResource;
use App\Models\Address;
use App\Models\FavouriteProduct;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class FavoriteController extends Controller
{
    public function index(): JsonResponse
    {
        $userId = auth()->id();
        $favoriteProducts = FavouriteProduct::query()
            ->where('user_id', $userId)
            ->get()
            ->pluck('product_id')->toArray();

        $products = Product::query()->whereIn('id', $favoriteProducts)->get();
        return response()->json([
            'products' => ProductResource::collection($products),
            'status' => true,

        ]);
    }

    public function store(FavoriteProductRequest $favoriteProductRequest): JsonResponse
    {
        $userId = \auth()->id();

        $favoriteProduct = FavouriteProduct::query()
            ->where('product_id', $favoriteProductRequest->product_id)
            ->where('user_id', $userId)
            ->first();

        if ($favoriteProduct) {
            $favoriteProduct->delete();
        } else
            FavouriteProduct::create([
                'user_id' => $userId,
                'product_id' => $favoriteProductRequest->product_id
            ]);
        return response()->json([
            'status' => true,
            'message' => trans('app.favorite_updated')
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteProductRequest;
use App\Http\Resources\FavoriteResource;
use App\Models\FavouriteProduct;
use Illuminate\Http\JsonResponse;



class FavoriteController extends Controller

{


    public function index():JsonResponse
    {
        $userId = auth()->id();

        $favoriteProducts = FavouriteProduct::query()
            ->with('user','product')
            ->get();
        return response()->json([
            'favorite_products'=>FavoriteResource::collection($favoriteProducts)
        ]);

    }

    public function store(FavoriteProductRequest $favoriteProductRequest): JsonResponse
    {
            $userId = \auth()->id();

            $favorite_product = FavouriteProduct::query()
                ->where('product_id', $favoriteProductRequest->product_id)
                ->where('user_id', $userId)
                ->first();
            if ($favorite_product)
                return response()->json(['message' => 'Already added to favorite list']);

            FavouriteProduct::create([
                'user_id' =>$userId,
                'product_id' => $favoriteProductRequest->product_id
            ]);
            return response()->json([
                'status'=>true,
                'message'=>trans('app.added to favorite products')
            ]);


    }


}

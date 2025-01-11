<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteProductRequest;
use App\Models\FavouriteProduct;
use http\Env\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Mockery\Exception;


class FavoriteController extends Controller
{
    public function addToFavorite(FavoriteProductRequest $favoriteProductRequest): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            if(!$user)
                return response()->json(['error'=>'Not Authenticated']);
            $favorite_product = FavouriteProduct::query()
                ->where('product_id', $favoriteProductRequest->product_id)
                ->where('user_id', $user->id)
                ->first();
            if ($favorite_product)
                return response()->json(['message' => 'Already added to favorite list']);

            FavouriteProduct::create([
                'user_id' =>$user->id,
                'product_id' => $favoriteProductRequest->product_id
            ]);
            return response()->json(['message' => 'Successfully added to favorite list'],201);
        }catch (Exception $exception)
        {
            return response()->json(['error'=>'An error occured'. $exception->getMessage()]);
        }



    }
}

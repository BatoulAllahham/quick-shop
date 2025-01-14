<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function index(): JsonResponse
    {
        $carts = Cart::query()->with(['product', 'productOption', 'store'])->where('user_id', auth()->id())->get();

        return response()->json([
            'carts' => CartResource::collection($carts),
            'status' => true,
            'message' => trans('app.success')
        ]);
    }

    public function store(CartRequest $cartRequest): JsonResponse
    {
        $userId = \auth()->id();
        $cart = Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $cartRequest->product_id)
            ->where('option_id', $cartRequest->option_id)
            ->first();
        if ($cart) {
            if ($cartRequest->quantity == 0) {
                $cart->delete();
            } else {
                $cart->quantity = $cartRequest->quantity;
                $cart->save();
            }
        } else {
            $product = Product::find($cartRequest->product_id);
            $payload = $cartRequest->all();
            $payload['user_id'] = $userId;
            $payload['store_id'] = $product->store_id;
            $cart = Cart::create($payload);
        }

        return response()->json([
            'status' => true,
            'message' => trans('app.success')
        ]);
    }
}

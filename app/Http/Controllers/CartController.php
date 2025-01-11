<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\ProductOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mockery\Exception;


class CartController extends Controller
{
    public function addToCart(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'option_id' => 'required|exists:product_options,id',
            'quantity' => 'required|integer'
        ]);
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $product = Product::query()->findOrFail($data['product_id']);
            $option = ProductOption::query()->findOrFail($data['option_id']);
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            $userId = $user->id;
            $cartItem = Cart::query()->where('user_id', $userId)
                ->where('product_id', $product->id)
                ->where('option_id', $option->id)
                ->first();
            if ($cartItem) {
                $cartItem->quantity += $data['quantity'];
                $cartItem->save();
            } else {
                $cartItem = Cart::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'option_id' => $option->id,
                    'quantity' => $data['quantity'],
                ]);
            }
            $option->quantity -= $data['quantity'];
            $option->save();
            return response()->json(['message' => 'Product added to cart successfully', 'cart' => $cartItem], 200);
        } catch (\Exception $exception) {
            {
                return response()->json(['error' => 'An error occurred while adding to cart'], 500);
            }
        }
    }


    public function removeFromCart(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'product_id' => 'required|exists:products,id',
                'option_id' => 'required|exists:product_options,id',
                'quantity' => 'nullable|integer|min:1',
            ]);


            /** @var \App\Models\User $user */
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            $userId = $user->id;
            $product = Product::query()->findOrFail($data['product_id']);
            $option = ProductOption::query()->findOrFail($data['option_id']);


            $cartItem = Cart::where('product_id', $product->id)
                ->where('option_id', $option->id)
                ->where('user_id', $userId)
                ->first();

            if ($cartItem) {

                $decreaseQuantity = $data['quantity'] ?? 1;
                if ($cartItem->quantity > $decreaseQuantity) {
                    $cartItem->quantity -= $decreaseQuantity;
                    $cartItem->save();
                } else {
                    $cartItem->delete();
                }
                $option->quantity += $decreaseQuantity;
                $option->save();

                return response()->json(['message' => 'Removed from the cart successfully', 'cart' => $cartItem]);
            } else {
                return response()->json(['error' => 'Product not found in cart'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while removing from cart'], 500);
        }
    }





}







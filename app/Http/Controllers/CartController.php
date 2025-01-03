<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;


class CartController extends Controller
{

    public function addToCart(Request $request): JsonResponse
    {
        Session::start();
        $product = Product::query()->findOrFail($request->product_id);
        $option = ProductOption::query()->findOrFail($request->id);
        $cart = session()->get('cart', []);
        $cartKey = $product->id . '-' . $option->id;

        //if the product is already in the cart, then just add one more to the quantity
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['option']['quantity']++;
        } else {
            //if the product and its option are not in the cart, add them
            $cart[$cartKey] = [
                "name" => $product->name,
                "description" => $product->description,
                "image" => $product->image,
                "option" => [
                    "name" => $option->name,
                    "quantity" => 1, // Initialize quantity to 1
                    "price" => $option->price
                ]
            ];
        }

        $option->quantity -= 1;
        $option->save();
        session()->put('cart', $cart);
        return response()->json(['message' => 'Added to the cart']);
    }


    public function removeFromCart(Request $request): JsonResponse
    {
        Session::start();
        $product = Product::query()->findOrFail($request->product_id);
        $option = ProductOption::query()->findOrFail($request->id);
        $cart = session()->get('cart', []);
        $cartKey = $product->id . '-' . $option->id;

        // Check if the product is in the cart
        if (isset($cart[$cartKey])) {
            // Decrease the quantity or remove the product if quantity is 1
            if ($cart[$cartKey]['option']['quantity'] > 1) {
                $cart[$cartKey]['option']['quantity']--;
            } else {
                unset($cart[$cartKey]);
            }
        }

        $option->quantity += 1;
        $option->save();
        session()->put('cart', $cart);
        return response()->json(['message' => 'Removed from the cart']);
    }


    public function getCart(): JsonResponse
    {
        $cart = session('cart', []);
        return response()->json(session()->get('cart', 'Cart is empty'));
    }

}

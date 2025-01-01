<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request): JsonResponse
    {
        $product = Product::query()->findOrFail($request->product_id);
        $option = ProductOption::query()->findOrFail($request->id);

        $cart = session()->get('cart', []);

        //if the cart is empty, we should initialize one
        if (empty($cart)) {
            $product->id = [
                "name" => $product->name,
                "description" => $product->description,
                "image" => $product->image,
                "option" => [
                    "name" => $option->name,
                    "quantity" => $option->quantity,
                    "price" => $option->price
                ]

            ];
            session()->put('cart', $cart);
            return response()->json(['message' => 'Added']);
        }


        //this is the cart key
        $cartKey = $product->id . '-' . $option->id;

        //if the product is already in the cart, then just add one more to the quantity
        if (isset($cart[$cartKey]))
            $cart[$cartKey]['quantity']++;


        //if the product and its option are not in the cart, add them
        else {
            $cart[$cartKey] = [
                "name" => $product->name,
                "description" => $product->description,
                "image" => $product->image,
                "option" => [
                    "name" => $option->name,
                    "quantity" => $option->quantity,
                    "price" => $option->price
                ]
            ];
        }
        session()->put('cart', $cart);


        return response()->json(['message' => 'added to he cart']);
    }




}

<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function show( $id) : JsonResponse
    {
        $product = Product::with('options')->find($id);
        return response()->json($product);

    }

}

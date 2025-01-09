<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request) : JsonResponse
    {
        $input =  $request->input('input_data');
        $products = Product::where('name','LIKE',"%{$input}%")
            ->with('store')
            ->get();
        $stores = Store::where('company_name','LIKE',"%{$input}%")
            ->get();
        return response() ->json([
            'products' => $products,
            'stores' => $stores,
        ]);
    }
}

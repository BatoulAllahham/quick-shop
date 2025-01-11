<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\StoreResource;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $input = $request->input('input_data');
        $products = Product::query()
            ->where('is_show', true)
            ->whereAny(['name', 'description'], 'LIKE', "%$input%")
            ->orWhereHas('category', fn(Builder $query) => $query->whereAny(['name'], 'LIKE', "%$input%"))
            ->with(['store', 'category'])
            ->get();
        $stores = Store::query()
            ->whereAny(['company_name'], 'LIKE', "%$input%")
            ->get();
        return response()->json([
            'products' => ProductResource::collection($products),
            'stores' => StoreResource::collection($stores),
        ]);
    }
}

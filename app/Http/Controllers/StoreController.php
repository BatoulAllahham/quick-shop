<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIdRequest;
use App\Http\Resources\StoreDetailsResource;
use App\Http\Resources\StoreResource;
use App\Models\Store;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
{
    public function index(): JsonResponse
    {
        $stores = Store::query()->with('mainCategories')->get();
        return response()->json([
            'stores' => StoreResource::collection($stores),
            'status' => true,
        ]);
    }


    public function show(StoreIdRequest $storeIdRequest): JsonResponse
    {
        $store = Store::with(['mainCategories', 'categories'])->find($storeIdRequest->store_id);
        return response()->json([
            'stores' => new StoreDetailsResource($store),
            'status' => true,
        ]);
    }
}

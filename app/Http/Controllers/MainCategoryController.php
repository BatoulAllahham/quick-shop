<?php

namespace App\Http\Controllers;

use App\Http\Requests\MainCategoryRequest;
use App\Http\Resources\MainCategoryResource;
use App\Http\Resources\StoreResource;
use App\Models\MainCategory;
use Illuminate\Http\JsonResponse;

class MainCategoryController extends Controller
{
    public function index():JsonResponse
    {
        $mainCategories = MainCategory::all();
        return response()->json([
            'main categories' => MainCategoryResource::collection($mainCategories),
            'status' => true,
        ]);
    }

    public function show(MainCategoryRequest $mainCategoryRequest) : JsonResponse
    {
        $mainCategory = MainCategory::query()->find($mainCategoryRequest->id);
        $stores =   $mainCategory->stores;
        return response()->json([
            'stores'=> StoreResource::collection($stores)
        ]);

    }




}

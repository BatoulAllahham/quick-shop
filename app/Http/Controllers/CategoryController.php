<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index($store_id): JsonResponse
    {
        $categories = Category::query()->where('store_id',$store_id)->get(); //to show the categories of a specific store
        return response()->json([
            'stores' => CategoryResource::collection($categories),
            'status' => true,
        ]);
    }
}

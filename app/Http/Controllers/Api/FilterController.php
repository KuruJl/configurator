<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FilterController extends Controller
{
    public function getFiltersForCategory(string $categorySlug): JsonResponse
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        // Находим всех производителей, у которых есть хотя бы один товар в этой категории
        $manufacturers = Manufacturer::whereHas('components', function ($query) use ($category) {
            $query->where('category_id', $category->id)->where('price', '>', 0);
        })->orderBy('name')->get(['id', 'name']);
        
        // В будущем сюда можно добавить сбор других фильтров (сокеты, линейки и т.д.)
        
        return response()->json([
            'manufacturers' => $manufacturers,
        ]);
    }
}
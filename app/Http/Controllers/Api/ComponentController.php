<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Component;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ComponentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Component::query()->with('manufacturer')->where('price', '>', 0);

        // Фильтрация по категории (обязательная)
        if ($request->has('category')) {
            $categorySlug = $request->query('category');
            
            // Используем first() вместо firstOrFail()
            $category = Category::where('slug', $categorySlug)->first();

            // Если категория не найдена, просто возвращаем пустой результат
            if (!$category) {
                return response()->json([]); // Возвращаем пустой массив
            }
            
            $query->where('category_id', $category->id);
        } else {
            return response()->json([]); // Если категория не передана, тоже возвращаем пустоту
        }
        
        // --- Фильтрация по производителям ---
        // $request->filled() проверяет, что параметр не пустой
        if ($request->filled('manufacturers') && is_array($request->query('manufacturers'))) {
            $query->whereIn('manufacturer_id', $request->query('manufacturers'));
        }
        
        // --- Поиск по названию ---
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->query('search') . '%');
        }

        // --- Сортировка ---
        $sortBy = $request->query('sort', 'id_desc'); // По умолчанию по ID
        if ($sortBy === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sortBy === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }
        
        // Убираем пагинацию, чтобы отдать все товары для модального окна
        $components = $query->get();

        return response()->json($components);
    }

    public function show(Component $component): JsonResponse
    {
        $component->load('category', 'manufacturer');
        return response()->json($component);
    }
}
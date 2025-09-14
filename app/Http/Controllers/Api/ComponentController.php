<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Component;
use App\Models\Category; // <-- Импортируем Category для фильтрации
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ComponentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        // Создаем запрос к базе данных
        $query = Component::query()->with('category', 'manufacturer');

        // ПРОВЕРКА ФИЛЬТРА ПО КАТЕГОРИИ
        // Если в URL есть параметр ?category=cpu, то фильтруем
        if ($request->has('category')) {
            $categorySlug = $request->query('category');
            
            // Находим категорию по ее 'slug' (например, 'protsessory')
            $category = Category::where('slug', $categorySlug)->first();
            
            if ($category) {
                // Если категория найдена, добавляем условие в наш запрос
                $query->where('category_id', $category->id);
            }
        }
        
        // Выполняем запрос и отдаем результат с пагинацией (по 24 товара на страницу)
        $components = $query->paginate(24);
        
        return response()->json($components);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Component  $component
     * @return JsonResponse
     */
    public function show(Component $component): JsonResponse
    {
        // Благодаря Route Model Binding, Laravel уже нашел нам компонент.
        // Нам остается только загрузить связанные с ним данные и вернуть.
        $component->load('category', 'manufacturer');
        
        return response()->json($component);
    }
}
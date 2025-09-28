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
    $query = Component::query()->with('manufacturer')->where('price', '>', 0);

    // Фильтрация по категории (обязательная)
    if ($request->has('category')) {
        $category = Category::where('slug', $request->query('category'))->firstOrFail();
        $query->where('category_id', $category->id);
    } else {
        // Если категория не указана, возвращаем ошибку или пустой массив
        return response()->json(['data' => []]);
    }

    // --- НОВАЯ ЛОГИКА ФИЛЬТРАЦИИ ---
    // Фильтр по производителям (принимает массив ID)
    if ($request->has('manufacturers')) {
        $query->whereIn('manufacturer_id', $request->query('manufacturers'));
    }

    // Фильтр по характеристикам (сокет, линейка и т.д.)
    if ($request->has('specs')) {
        // specs будет массивом вида: ['Сокет' => 'AM5', 'Линейка' => 'Ryzen 7']
        foreach ($request->query('specs') as $key => $value) {
            // ->whereJsonContains() - магия Laravel для поиска в JSON-колонке
            $query->whereJsonContains('specifications->' . $key, $value);
        }
    }
    
    // Поиск по названию
    if ($request->has('search')) {
        $query->where('name', 'LIKE', '%' . $request->query('search') . '%');
    }
    
    // --- НОВАЯ ЛОГИКА СОРТИРОВКИ ---
    $sortBy = $request->query('sort', 'popularity'); // По умолчанию - популярность
    if ($sortBy === 'price_asc') {
        $query->orderBy('price', 'asc');
    } elseif ($sortBy === 'price_desc') {
        $query->orderBy('price', 'desc');
    }
    // (Логику для 'popularity' можно будет добавить позже, пока сортируем по ID)
    $query->orderBy('id', 'desc');
    

    $components = $query->get(); // Вернем пагинацию, но по 12 штук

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
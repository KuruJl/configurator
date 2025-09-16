<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Component;
use App\Services\CompatibilityService; // <-- 1. Импортируем наш сервис
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AssemblyController extends Controller
{
    /**
     * Проверяет совместимость переданного набора компонентов.
     *
     * @param Request $request
     * @param CompatibilityService $compatibilityService // <-- 2. Laravel сам "внедрит" его сюда
     * @return JsonResponse
     */
    public function checkCompatibility(Request $request, CompatibilityService $compatibilityService): JsonResponse
    {
        // 3. Проверяем, что нам прислали массив ID компонентов
        $validated = $request->validate([
            'component_ids' => 'required|array',
            'component_ids.*' => 'integer|exists:components,id' // Каждый ID должен быть числом и существовать в таблице components
        ]);

        // 4. Находим в базе все компоненты по их ID
        $components = Component::with('category')->whereIn('id', $validated['component_ids'])->get();

        // 5. Вызываем наш сервис для проверки!
        $errors = $compatibilityService->checkAssembly($components->all());

        // 6. Формируем и возвращаем ответ
        if (empty($errors)) {
            return response()->json([
                'compatible' => true,
                'message' => 'Все компоненты совместимы!'
            ]);
        } else {
            return response()->json([
                'compatible' => false,
                'errors' => $errors
            ], 422); // 422 - стандартный код для ошибок валидации
        }
    }
}
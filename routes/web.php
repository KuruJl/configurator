<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// --- ДОБАВЬ ЭТИ ИМПО GET /api/filters/{categorySlug} РТЫ ---
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ComponentController;
use App\Http\Controllers\Api\AssemblyController;
use App\Http\Controllers\Api\FilterController;

Route::get('/configurator', function () {
    return Inertia::render('Index');
});Route::prefix('api')->group(function () {
   
    Route::get('/filters/{categorySlug}', [FilterController::class, 'getFiltersForCategory']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/assemblies/check-compatibility', [AssemblyController::class, 'checkCompatibility']);
    Route::get('/components', [ComponentController::class, 'index']);
    Route::get('/components/{component}', [ComponentController::class, 'show']);
});


require __DIR__.'/auth.php';
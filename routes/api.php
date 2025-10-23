<?php

use App\Http\Controllers\UserInfoController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\DishController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Публичные API маршруты (без аутентификации)
Route::prefix('v1')->group(function () {
    // Получение списка публичных блюд
    Route::get('/dishes/public', function () {
        return response()->json([
            'dishes' => \App\Models\Dish::whereNull('created_user_id')->get()
        ]);
    });
});

// Защищенные API маршруты (требуют аутентификации)
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    
    // Информация о текущем пользователе
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'info' => $request->user()->info
        ]);
    });
    
    // API для информации о пользователе (возвращает JSON)
    Route::prefix('user')->group(function () {
        Route::get('/info', function (Request $request) {
            $userInfo = $request->user()->info;
            return response()->json([
                'user_info' => $userInfo,
                'calculated_norms' => $userInfo ? [
                    'bmi' => $userInfo->calculateBMI(),
                    'bmr' => $userInfo->calculateBMR(),
                    'daily_calories' => $userInfo->calculateDailyCalories(),
                    'daily_water' => $userInfo->calculateWaterNorm(),
                    'daily_protein' => $userInfo->calculateProteinNorm(),
                    'daily_fat' => $userInfo->calculateFatNorm(),
                    'daily_carbs' => $userInfo->calculateCarbsNorm(),
                ] : null
            ]);
        });
        
        Route::post('/info', [UserInfoController::class, 'apiStore']);
        Route::delete('/info', [UserInfoController::class, 'apiDestroy']);
    });
    
    // API для приемов пищи
    Route::prefix('meals')->group(function () {
        Route::get('/', [MealController::class, 'apiIndex']);
        Route::post('/', [MealController::class, 'apiStore']);
        Route::get('/{meal}', [MealController::class, 'apiShow']);
        Route::put('/{meal}', [MealController::class, 'apiUpdate']);
        Route::delete('/{meal}', [MealController::class, 'apiDestroy']);
        
        // Добавление блюда к приему пищи
        Route::post('/{meal}/dishes', [MealController::class, 'apiAttachDish']);
        Route::delete('/{meal}/dishes/{dish}', [MealController::class, 'apiDetachDish']);
    });
    
    // API для блюд
    Route::prefix('dishes')->group(function () {
        Route::get('/', function (Request $request) {
            $user = $request->user();
            $dishes = \App\Models\Dish::where(function ($query) use ($user) {
                $query->where('created_user_id', $user->id)
                      ->orWhereNull('created_user_id');
            })->get();
            
            return response()->json(['dishes' => $dishes]);
        });
        
        Route::post('/', [DishController::class, 'apiStore']);
        Route::get('/{dish}', [DishController::class, 'apiShow']);
        Route::put('/{dish}', [DishController::class, 'apiUpdate']);
        Route::delete('/{dish}', [DishController::class, 'apiDestroy']);
    });
    
    // API для статистики
    Route::prefix('stats')->group(function () {
        Route::get('/daily', function (Request $request) {
            $user = $request->user();
            $date = $request->get('date', now()->format('Y-m-d'));
            
            // Получаем приемы пищи за день
            $meals = $user->meals()
                ->whereDate('mealtime', $date)
                ->with('dishes')
                ->get();
            
            $totalCalories = 0;
            $totalProtein = 0;
            $totalFat = 0;
            $totalCarbs = 0;
            
            foreach ($meals as $meal) {
                foreach ($meal->dishes as $dish) {
                    $weight = $dish->pivot->weight / 100; // вес в граммах / 100
                    $totalCalories += $dish->calories * $weight;
                    // Здесь можно добавить расчет белков, жиров, углеводов если они есть в модели Dish
                }
            }
            
            return response()->json([
                'date' => $date,
                'meals' => $meals,
                'totals' => [
                    'calories' => $totalCalories,
                    'protein' => $totalProtein,
                    'fat' => $totalFat,
                    'carbs' => $totalCarbs,
                ],
                'norms' => $user->info ? [
                    'calories' => $user->info->daily_calories_norm,
                    'protein' => $user->info->daily_protein_norm,
                    'fat' => $user->info->daily_fat_norm,
                    'carbs' => $user->info->daily_carbs_norm,
                ] : null
            ]);
        });
        
        Route::get('/weekly', function (Request $request) {
            // Статистика за неделю
            return response()->json(['message' => 'Weekly stats endpoint']);
        });
        
        Route::get('/monthly', function (Request $request) {
            // Статистика за месяц
            return response()->json(['message' => 'Monthly stats endpoint']);
        });
    });
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/profile/info', [UserInfoController::class, 'show']);
    Route::post('/profile/info', [UserInfoController::class, 'store']);
    Route::delete('/profile/info/{id}', [UserInfoController::class, 'destroy']);
});

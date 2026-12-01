<?php

use App\Http\Controllers\DiaryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard', function () {
    return redirect('/');});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->name('profile.avatar');

    Route::get('/diary', [DiaryController::class, 'index'])
        ->name('diary.index');

    Route::post('/diary/food', [DiaryController::class, 'store'])
        ->name('diary.food.store');

    Route::delete('/diary/food/{mealId}/{dietId}', [DiaryController::class, 'destroyFood'])
        ->name('diary.food.destroy');

    Route::get('/diary/foods/search', [DiaryController::class, 'searchFoods'])
        ->name('diary.foods.search');

    Route::get('/diary/meal', [DiaryController::class, 'meal'])
        ->name('diary.meal');

    Route::post('/diary/favorites', [DiaryController::class, 'storeFavorite'])
        ->name('diary.favorites.store');

    Route::get('/food/create', [DiaryController::class, 'createFood'])
        ->name('food.create');

    Route::post('/food', [DiaryController::class, 'storeFood'])
        ->name('food.store');
});

require __DIR__.'/auth.php';

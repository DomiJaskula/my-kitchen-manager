<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FridgeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;




Route::get('/', [DashboardController::class, 'index'])->name('home');

// Fridge
Route::get('/fridge', [FridgeController::class, 'index'])->name('fridge.index');
Route::get('/fridge/create', [FridgeController::class, 'create'])->name('fridge.create');
Route::get('/fridge/{fridgeItem}/edit', [FridgeController::class, 'edit'])->name('fridge.edit');
Route::post('/fridge', [FridgeController::class, 'store'])->name('fridge.store');
Route::put('/fridge/{fridgeItem}', [FridgeController::class, 'update'])->name('fridge.update');

// Recipes
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');

// Schedules
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

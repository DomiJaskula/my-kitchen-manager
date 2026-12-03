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
Route::post('/fridge', [FridgeController::class, 'store'])->name('fridge.store');

// Recipes
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');

// Schedules
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

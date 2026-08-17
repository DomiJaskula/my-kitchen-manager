<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FridgeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;




Route::get('/', [DashboardController::class, 'index'])->name('home');

// Fridge
Route::get('/fridge', [FridgeController::class, 'index'])->name('fridge.index');

// Recipes
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

// Schedules
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

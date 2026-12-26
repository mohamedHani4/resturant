<?php

use App\Http\Controllers\MealController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/hours', 'pages.hours')->name('hours');

Route::get('/meals/category/{name}', [MealController::class, 'category'])
    ->whereIn('name', ['main', 'starter', 'dessert'])
    ->name('meals.category');

Route::resource('meals', MealController::class)
    ->only(['index', 'show'])
    ->whereNumber('meal');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');

<?php

use App\Models\Pizza;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $pizzas = Pizza::query()->get();

    return view('welcome', compact('pizzas'));
})->name('home');

Route::get('/pizzas/{pizza}', function (Pizza $pizza) {
    return view('pizza.show', compact('pizza'));
})->name('pizzas.show');

Route::get('/ingredients/{ingredient}', function (string $ingredient) {
    $pizzas = Pizza::query()
        ->whereJsonContains('ingredients', $ingredient)
        ->get();

    return view('ingredients.show', compact('ingredient', 'pizzas'));
})->name('ingredients.show');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';

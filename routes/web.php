<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;

Route::get('/', function () {
  return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

  Route::view('/dashboard', 'dashboard')
    ->name('dashboard');

  Route::resource('categorias', CategoriaController::class);

  Route::resource('marcas', MarcaController::class);

});
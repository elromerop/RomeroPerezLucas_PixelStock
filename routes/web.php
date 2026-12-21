<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/productes',[ProducteController::class,'index'])->name('productes.index');
Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.perPlataforma');
Route::get('/categories',[CategoriaController::class,'index'])->name('categories.index');
Route::get('/productes/create', [ProducteController::class, 'create'])->name('productes.create');
Route::post('/productes', [ProducteController::class, 'store'])->name('productes.store');
Route::get('/productes/{producte}', [ProducteController::class, 'show'])->name('productes.show');
Route::get('/productes/{producte}/edit', [ProducteController::class, 'edit'])->name('productes.edit');
Route::put('/productes/{producte}/', [ProducteController::class, 'update'])->name('productes.update');
Route::get('/productes/inactius',[ProducteController::class,'inactius'])->name('productes.inactius');
Route::get('/productes/{producte}/desactivar', [ProducteController::class, 'desactivar'])->name('productes.desactivar');
Route::get('/productes/{producte}/reactivar', [ProducteController::class, 'reactivar'])->name('productes.reactivar');

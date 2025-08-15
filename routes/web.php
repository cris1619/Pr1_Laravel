<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/producto/index', [ProductoController::class, 'index'])->name('producto.index'); 
Route::get('/producto/welcome', [ProductoController::class, 'welcome'])->name('producto.welcome');
Route::get('/producto/crear',[ProductoController::class, 'create'])->name('producto.crear');
Route::post('/producto/guardar',[ProductoController::class, 'store'])->name('producto.guardar');
Route::post('/producto/eliminar/{id}',[ProductoController::class, 'destroy'])->name('producto.eliminar');

Route::get('/producto/editar/{id}',[ProductoController::class, 'edit'])->name('producto.editar');




Route::post('/producto/actualizar/{id}',[ProductoController::class, 'update'])->name('producto.actualizar');



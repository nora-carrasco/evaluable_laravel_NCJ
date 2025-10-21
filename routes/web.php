<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_NCJ_Controller;  // Importa el controlador

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/productos', [Producto_NCJ_Controller::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [Producto_NCJ_Controller::class, 'show'])->name('productos.show');
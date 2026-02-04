<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Captura todas as rotas e retorna a view principal para o Vue Router gerenciar
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivroController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/livros', [LivroController::class, 'index']);

Route::get('/livros/create', [LivroController::class, 'create']);

Route::post('/livros', [LivroController::class, 'store']);
<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.main_layout');
});

// Criando a rota que chama o controller e renderiza a view home
Route::get('/show', [MainController::class, 'showPage'])->name('show');

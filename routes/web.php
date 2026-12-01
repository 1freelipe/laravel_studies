<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.main_layout');
});

Route::view('/home', 'home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');

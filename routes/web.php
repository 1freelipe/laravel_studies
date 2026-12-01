<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.main_layout');
});

Route::view('home', 'home', ['name' => 'Felipe Rodrigues Teixeira']);

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hrd/dashboard', function () {
    return view('hrd.dashboard');
});

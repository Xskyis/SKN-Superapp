<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hrd/dashboard', function () {
    return view('hrd.dashboard');
});

Route::get('/hrd/pegawai', function () {
    return view('hrd.pegawai');
});

Route::get('/hrd/absensi', function () {
    return view('hrd.absensi'); 
});

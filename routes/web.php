<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dashboard', function () {
    return view('index');
});

Route::get('/auth/login', function () {
    return view('auth.login');
});

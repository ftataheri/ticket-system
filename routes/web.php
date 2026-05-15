<?php

use Illuminate\Support\Facades\Route;

Route::view('/login', 'login');
Route::view('/register', 'register');
Route::view('/tickets', 'tickets');

require __DIR__ . '/auth.php';

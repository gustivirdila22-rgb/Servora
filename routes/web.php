
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', function () {
    return 'Halaman Login Servora';
})->name('login');

Route::get('/register', function () {
    return 'Halaman Pendaftaran Bengkel';
})->name('register');

Route::get('/pantau-progres', function () {
    return 'Halaman Pantau Progres Servis';
})->name('pantau-progres');

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// routes/web.php
Route::get('/hello', function () {
    return "Halo, Fadhil";
});

// Routing dengan parameter
Route::get('/user/{nama}', function ($nama) {
    return "Nama Saya $nama!";
});

// Routing dengan parameter opsional
Route::get('/greet/{name?}', function ($name = 'Guest') {
    return "Halo, $name";
});

// Routing dengan View
Route::get('/profile', function () {
    return view('profile');
});

// Routing dengan Data ke View
Route::get('/about', function () {
    return view('about', ['name' => 'Fadhil']);
});

// Routing dengan Named Route
Route::get('/home', function () {
    return "Halo, Ini adalah halaman Home";
})->name('home.page');

use App\Http\Controllers\DataController;

Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);



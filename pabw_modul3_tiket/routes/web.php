<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', fn() => redirect()->route('tiket.form'));

Route::get('/tiket', [TicketController::class, 'form'])->name('tiket.form');
Route::post('/tiket/proses', [TicketController::class, 'proses'])->name('tiket.proses');


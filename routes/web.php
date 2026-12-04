<?php

use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/pesan', [TiketController::class, 'pesan'])->name('tiket.pesan');
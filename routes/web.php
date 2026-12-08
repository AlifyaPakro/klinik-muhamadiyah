<?php

use App\Http\Controllers\KlinikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KlinikController::class, 'index'])->name('home');
Route::get('/profil', [KlinikController::class, 'profil'])->name('profil');
Route::get('/dokter', [KlinikController::class, 'dokter'])->name('dokter');
Route::get('/jadwal', [KlinikController::class, 'jadwal'])->name('jadwal');
Route::get('/fasilitas', [KlinikController::class, 'fasilitas'])->name('fasilitas');
Route::get('/ulasan', [KlinikController::class, 'ulasan'])->name('ulasan');
Route::post('/ulasan', [KlinikController::class, 'kirimUlasan'])->name('ulasan.store')->middleware('throttle:3,1');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

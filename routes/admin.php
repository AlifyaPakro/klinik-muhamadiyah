<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Poster
    Route::post('/poster', [AdminController::class, 'storePoster'])->name('poster.store');
    Route::delete('/poster/{id}', [AdminController::class, 'destroyPoster'])->name('poster.destroy');
    
    // Doctor
    Route::post('/doctor', [AdminController::class, 'storeDoctor'])->name('doctor.store');
    Route::put('/doctor/{id}', [AdminController::class, 'updateDoctor'])->name('doctor.update');
    Route::delete('/doctor/{id}', [AdminController::class, 'destroyDoctor'])->name('doctor.destroy');

    // Facility
    Route::post('/facility', [AdminController::class, 'storeFacility'])->name('facility.store');
    Route::put('/facility/{id}', [AdminController::class, 'updateFacility'])->name('facility.update');
    Route::delete('/facility/{id}', [AdminController::class, 'destroyFacility'])->name('facility.destroy');
    
    // Comment
    Route::delete('/comment/{id}', [AdminController::class, 'destroyComment'])->name('comment.destroy');
});

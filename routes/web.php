<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntreanController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', [AntreanController::class, 'index'])->name('home');
Route::get('/antrean', [AntreanController::class, 'create'])->name('antrean.create');
Route::post('/antrean', [AntreanController::class, 'store'])->name('antrean.store');
Route::get('/antrean/{antrean}/struk', [AntreanController::class, 'struk'])->name('antrean.struk');

// ================================
// AUTH (Breeze)
// ================================


// ================================
// ADMIN (cukup pakai auth bawaan Breeze)
// ================================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/antrean', [AdminController::class, 'antreanIndex'])->name('antrean.index');
    Route::patch('/antrean/{antrean}/status', [AdminController::class, 'antreanUpdateStatus'])->name('antrean.updateStatus');
    Route::delete('/antrean/{antrean}', [AdminController::class, 'antreanDestroy'])->name('antrean.destroy');

    Route::get('/layanan', [AdminController::class, 'layananIndex'])->name('layanan.index');
    Route::post('/layanan', [AdminController::class, 'layananStore'])->name('layanan.store');
    Route::patch('/layanan/{layanan}', [AdminController::class, 'layananUpdate'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [AdminController::class, 'layananDestroy'])->name('layanan.destroy');
    Route::get('/barber', [AdminController::class, 'barberIndex'])->name('barber.index');
Route::post('/barber', [AdminController::class, 'barberStore'])->name('barber.store');
Route::patch('/barber/{barber}', [AdminController::class, 'barberUpdate'])->name('barber.update');
Route::patch('/barber/{barber}/toggle', [AdminController::class, 'barberToggle'])->name('barber.toggle');
Route::delete('/barber/{barber}', [AdminController::class, 'barberDestroy'])->name('barber.destroy');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

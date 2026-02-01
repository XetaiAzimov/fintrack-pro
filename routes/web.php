<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Bütün Dashboard işləri bu blokun daxilində olmalıdır
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard-u görmək
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 2. Yeni hesabat əlavə etmək
    Route::post('/add-report', [DashboardController::class, 'store'])->name('report.store');
    
    // 3. Hesabatı silmək (Xətanın həlli buradadır!)
    Route::delete('/report/{report}', [DashboardController::class, 'destroy'])->name('report.destroy');
    
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
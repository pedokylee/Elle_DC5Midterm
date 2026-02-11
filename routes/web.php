<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/jobs', [JobPostingController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobPostingController::class, 'show'])->name('jobs.show');

Route::middleware(['auth', 'verified'])->group(function () {

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('dashboard/jobs')->name('dashboard.jobs.')->group(function () {
        Route::get('/', [JobPostingController::class, 'myJobs'])->name('index');
        Route::get('/create', [JobPostingController::class, 'create'])->name('create');
        Route::post('/', [JobPostingController::class, 'store'])->name('store');
        Route::get('/{job}/edit', [JobPostingController::class, 'edit'])->name('edit');
        Route::put('/{job}', [JobPostingController::class, 'update'])->name('update');
        Route::delete('/{job}', [JobPostingController::class, 'destroy'])->name('destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
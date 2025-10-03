<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
// dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resources([
        'categories' => CategoryController::class,
        'types'      => TypeController::class,
        'vehicles'   => VehicleController::class,
        'papers'     => PaperController::class,
    ]);

    Route::post('/papers/{paper}/download', [PaperController::class, 'download'])->name('papers.download');
    Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'changePasswordForm'])->name('password.change');

    Route::put('/update-password', [AuthController::class, 'changePassword'])->name('password.update');

// settings routes
    Route::get('/settings', [AuthController::class, 'changePasswordForm'])->name('settings.index');
});

// Auth routes
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/settings', function () {
    // Handle settings update
})->name('settings');

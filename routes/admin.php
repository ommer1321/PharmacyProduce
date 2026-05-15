<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DrugController;
use App\Http\Controllers\Admin\ProspectusController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/giris', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/giris', [AuthController::class, 'login']);
});

Route::post('/cikis', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('ilaclar', DrugController::class)
        ->parameters(['ilaclar' => 'drug'])
        ->names('drugs')
        ->except(['show']);

    Route::get('ilaclar/{drug}/prospektus/{locale}', [ProspectusController::class, 'edit'])->name('prospectus.edit');
    Route::put('ilaclar/{drug}/prospektus/{locale}', [ProspectusController::class, 'update'])->name('prospectus.update');
});

<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CompareController;
use App\Http\Controllers\Web\DrugController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ReminderController;
use App\Http\Controllers\Web\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ara', [SearchController::class, 'index'])->name('search');
Route::get('/ara/barkod', [SearchController::class, 'barcode'])->name('search.barcode');
Route::get('/karsilastir', [CompareController::class, 'index'])->name('compare');
Route::get('/ilaclar', [DrugController::class, 'index'])->name('drugs.index');

Route::get('/ilac/{drug}', [DrugController::class, 'show'])->name('drugs.show');
Route::get('/ilac/{drug}/prospektus', [DrugController::class, 'prospectus'])->name('drugs.prospectus');
Route::get('/ilac/{drug}/pdf', [DrugController::class, 'pdf'])->name('drugs.pdf');

Route::middleware('guest')->group(function () {
    Route::get('/giris', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/giris', [AuthController::class, 'login']);
    Route::get('/kayit', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/kayit', [AuthController::class, 'register']);
});

Route::post('/cikis', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('hesabim')->name('account.')->group(function () {
    Route::get('/favoriler', [AccountController::class, 'favorites'])->name('favorites');
    Route::get('/gecmis', [AccountController::class, 'history'])->name('history');
    Route::post('/favori/{drug}', [AccountController::class, 'toggleFavorite'])->name('favorite.toggle');
    Route::post('/not/{drug}', [AccountController::class, 'saveNote'])->name('note.save');

    Route::get('/hatirlaticilar/feed', [ReminderController::class, 'feed'])->name('reminders.feed');
    Route::get('/hatirlaticilar', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/hatirlaticilar', [ReminderController::class, 'store'])->name('reminders.store');
    Route::put('/hatirlaticilar/{reminder}', [ReminderController::class, 'update'])->name('reminders.update');
    Route::delete('/hatirlaticilar/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
    Route::post('/hatirlaticilar/{reminder}/toggle', [ReminderController::class, 'toggle'])->name('reminders.toggle');
});

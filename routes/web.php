<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\TransactionController;

/*
|--------------------------------------------------------------------------
| Rute User / Public Area
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/checkout/{id}', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/{id}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/my-ticket', [TicketController::class, 'index'])->name('my-ticket');

/*
|--------------------------------------------------------------------------
| Rute Admin Area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Resource CRUD
    Route::resource('events',     EventAdminController::class);
    Route::resource('partners',   PartnerController::class);
    Route::resource('categories', CategoryController::class);

});
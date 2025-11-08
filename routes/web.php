<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ActionController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return app(\App\Http\Controllers\IndexController::class)->index();
})->name('index');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm']);
    Route::post('/login', [AuthController::class, 'login']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout']);


    Route::get('/debts/paid', [DebtController::class, 'paid'])->name('debts.paid');

    Route::get('/actions/{debt}/create', [ActionController::class, 'create'])->name('actions.create');
    Route::post('/actions/{debt}', [ActionController::class, 'store'])->name('actions.store');

    Route::resources([
        'customers' => CustomerController::class,
        'debts' => DebtController::class,
        'partners' => PartnerController::class,
    ]);
});

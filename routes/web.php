<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
Route::get('/transfers/create', [TransferController::class, 'create'])->name('transfers.create');
Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');
Route::get('/transfers/{transfer}', [TransferController::class, 'show'])->name('transfers.show');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

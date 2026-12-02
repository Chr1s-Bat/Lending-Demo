<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoanController::class, 'index'])->name('home');
Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);

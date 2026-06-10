<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibrarianStatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('books', BookController::class);
    Route::resource('readers', ReaderController::class);
    Route::resource('loans', LoanController::class);
    
    Route::get('loan/return/{id}', [LoanController::class, 'returnLoan'])->name('loan.return');
    Route::delete('loans/{id}', [LoanController::class, 'destroy'])->name('loans.destroy');
    
    Route::get('debtors', [LoanController::class, 'debtors'])->name('debtors');
    
    Route::get('/librarians/schedule', [LibrarianStatsController::class, 'schedule'])->name('librarians.schedule');
    Route::get('/librarians/stats/{id}', [LibrarianStatsController::class, 'stats'])->name('librarians.stats');
    Route::post('/librarians/start-shift', [LibrarianStatsController::class, 'startShift'])->name('librarians.startShift');
    Route::post('/librarians/end-shift', [LibrarianStatsController::class, 'endShift'])->name('librarians.endShift');
});

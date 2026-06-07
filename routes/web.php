<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



use App\Http\Controllers\BudgetReportController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\OpeningBalanceController;

// Home page
Route::get('/', function () {
    return redirect()->route('finance.index');
});

// Budget Routes
Route::prefix('budget')->group(function () {
    Route::get('/', [BudgetReportController::class, 'index'])->name('budget.index');
    Route::post('/upload', [BudgetReportController::class, 'upload'])->name('budget.upload');
    Route::get('/pdf', [BudgetReportController::class, 'downloadPDF'])->name('budget.pdf');
    Route::get('/clear-filters', [BudgetReportController::class, 'clearFilters'])->name('budget.clear');
});

// Finance Routes
Route::prefix('finance')->group(function () {
    Route::get('/', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/upload', [FinanceController::class, 'upload'])->name('finance.upload');
    Route::get('/pdf', [FinanceController::class, 'downloadPDF'])->name('finance.pdf');
    Route::get('/clear-filters', [FinanceController::class, 'clearFilters'])->name('finance.clear');
    Route::delete('/{id}', [FinanceController::class, 'destroy'])->name('finance.destroy');
    Route::delete('/bulk-delete', [FinanceController::class, 'bulkDelete'])->name('finance.bulk-delete');
    Route::get('/export', [FinanceController::class, 'exportCSV'])->name('finance.export');
});


// Opening Balance Routes
Route::prefix('opening_balance')->group(function () {
    Route::get('/', [OpeningBalanceController::class, 'index'])->name('opening.index');
    Route::post('/store', [OpeningBalanceController::class, 'store'])->name('opening.store');
    Route::get('/edit/{id}', [OpeningBalanceController::class, 'edit'])->name('opening.edit');
    Route::put('/update/{id}', [OpeningBalanceController::class, 'update'])->name('opening.update');
    Route::delete('/delete/{id}', [OpeningBalanceController::class, 'destroy'])->name('opening.delete');
});

use App\Http\Controllers\SupplementaryController;

Route::prefix('supplementary')->group(function () {

    Route::get(
        '/',
        [SupplementaryController::class, 'index']
    )->name('supplementary.index');

    Route::post(
        '/store',
        [SupplementaryController::class, 'store']
    )->name('supplementary.store');

    Route::delete(
        '/delete/{id}',
        [SupplementaryController::class, 'destroy']
    )->name('supplementary.delete');

    Route::get('/supplementary/edit/{id}', [SupplementaryController::class, 'edit'])->name('supplementary.edit');
Route::put('/supplementary/update/{id}', [SupplementaryController::class, 'update'])->name('supplementary.update');

});


use App\Http\Controllers\NetAllocationController;

Route::prefix('net-allocation')->group(function () {

    Route::get(
        '/',
        [NetAllocationController::class, 'index']
    )->name('netallocation.index');

});


use App\Http\Controllers\MonthlyFincanceController;

Route::prefix('monthly-fincance')->group(function () {

    Route::get(
        '/',
        [MonthlyFincanceController::class, 'index']
    )->name('monthly_fincance.index');

    Route::post(
        '/upload',
        [MonthlyFincanceController::class, 'upload']
    )->name('monthly_fincance.upload');

    Route::get(
        '/pdf',
        [MonthlyFincanceController::class, 'downloadPDF']
    )->name('monthly_fincance.pdf');

    Route::get(
        '/clear-filters',
        [MonthlyFincanceController::class, 'clearFilters']
    )->name('monthly_fincance.clear');
});


use App\Http\Controllers\NetExpenditureController;

Route::prefix('net-expenditure')->group(function () {
    Route::get('/', [NetExpenditureController::class, 'index'])->name('net-expenditure.index');
    Route::get('/clear', [NetExpenditureController::class, 'clearFilters'])->name('net-expenditure.clear');
    Route::get('/pdf', [NetExpenditureController::class, 'exportPDF'])->name('net-expenditure.pdf');
    Route::get('/export', [NetExpenditureController::class, 'exportCSV'])->name('net-expenditure.export');
});
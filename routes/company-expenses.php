<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyExpenseController;

Route::middleware(['auth', 'verified', 'restrict.ip'])
    ->controller(CompanyExpenseController::class)
    ->group(function () {
        Route::get('/company-expense', 'index')->name('company-expense.index');
        Route::get('/company-expense/create', 'create')->name('company-expense.create');
        Route::post('/company-expense', 'store')->name('company-expense.store');
        Route::get('/company-expense/{expense}/edit', 'edit')->name('company-expense.edit');
        Route::put('/company-expense/{expense}', 'update')->name('company-expense.update');
        Route::delete('/company-expense/{expense}', 'destroy')->name('company-expense.destroy');
    });

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
Route::get('/items-by-category/{id}', [LoanController::class, 'getItemsByCategory']);

Route::resource('categories', CategoryController::class);
Route::resource('items', ItemController::class);

Route::patch('/loans/{id}/return', [LoanController::class, 'returnItem'])->name('loans.return');

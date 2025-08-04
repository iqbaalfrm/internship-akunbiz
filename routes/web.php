<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman Produk
Route::get('/', [ProdukController::class, 'index'])->name('index.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

// Pemasukan
Route::get('/incomes', [TransactionController::class, 'index'])->name('incomes.index');
Route::get('/incomes/create', [TransactionController::class, 'create'])->name('incomes.create');
Route::post('/incomes', [TransactionController::class, 'store'])->name('incomes.store');
Route::get('/incomes/{id}/edit', [TransactionController::class, 'edit'])->name('incomes.edit');
Route::put('/incomes/{id}', [TransactionController::class, 'update'])->name('incomes.update');
Route::delete('/incomes/{id}', [TransactionController::class, 'destroy'])->name('incomes.destroy');


<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DailyStockController;
use App\Http\Controllers\ProductSaleController;

// Route untuk input Stok Harian (Mas Tole)
//Route::get('/auditor/stok-harian', [DailyStockController::class, 'index'])->name('stok.index');
//Route::post('/auditor/stok-harian', [DailyStockController::class, 'store'])->name('stok.store');

// Route untuk input Penjualan Produk (Mas Tole)
//Route::get('/auditor/penjualan', [ProductSaleController::class, 'index'])->name('penjualan.index');
//Route::post('/auditor/penjualan', [ProductSaleController::class, 'store'])->name('penjualan.store');
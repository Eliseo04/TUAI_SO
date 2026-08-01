<?php


use App\Http\Controllers\Main\BarangMasukController;
use App\Http\Controllers\Main\DashboardController;
use App\Http\Controllers\Main\InputPenjualanController;

use App\Http\Controllers\Master\IngridientsController;
use App\Http\Controllers\Master\ProdukFormulaController;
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
    return view('Main.Dashboard');
});

// MAIN
Route::get('/Dashboard', [DashboardController::class, 'Index'])->name('Dashboard');
Route::get('/BarangMasuk', [BarangMasukController::class, 'Index'])->name('BarangMasuk');
Route::post('/BarangMasuk', [BarangMasukController::class, 'store']);
Route::get('/InputPenjualan', [InputPenjualanController::class, 'Index'])->name('InputPenjualan');
Route::post('/InputPenjualan', [InputPenjualanController::class, 'store']);

// MASTER
Route::get('/Ingridients', [IngridientsController::class, 'Index'])->name('Ingridients');
Route::post('/Ingridients', [IngridientsController::class, 'store']);
Route::put('/Ingridients/{ingredient}', [IngridientsController::class, 'update']);
Route::delete('/Ingridients/{ingredient}', [IngridientsController::class, 'destroy']);
Route::get('/ProdukFormula', [ProdukFormulaController::class, 'Index'])->name('ProdukFormula');
Route::post('/ProdukFormula', [ProdukFormulaController::class, 'store']);
Route::delete('/ProdukFormula/{product}', [ProdukFormulaController::class, 'destroy']);
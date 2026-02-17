<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseSaleLogCsvController;
use App\Http\Controllers\PurchaseSaleLogController;

Route::get('/', function () {
    return view('workspace/index');
});

Route::get('/', [PurchaseSaleLogController::class, 'index'])->name('purchaseSaleLog.index');
Route::post('/', [PurchaseSaleLogController::class, 'store'])->name('purchaseSaleLog.store');

Route::get('/dashboard/import', [PurchaseSaleLogCsvController::class, 'show']);
Route::post('/dashboard/import', [PurchaseSaleLogCsvController::class, 'store']);

Route::resource('workspace', PurchaseSaleLogController::class);
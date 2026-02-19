<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('barang',[BarangController::class,'create'])->name('barang.create');
//Route::resource('barang', BarangController::class);

Route::resources([
    'barang' => BarangController::class,
    'supplier' => SupplierController::class,
    'kategori' => KategoriController::class
]);






<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\produkController;
use App\Http\Controllers\pelangganController;
use App\Http\Controllers\pembayaranController;
use App\Http\Controllers\PenjualanController;

//Route::get('/', function () {
    //return view('welcome');
//});


Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'register')->name('register');
    Route::post('register', 'registerSave')->name('register.save');
    
    Route::get('login', 'login')->name('login');
    Route::post('login', 'loginAction')->name('login.action');
    
    Route::get('logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
        })->name('dashboard');   

    Route::controller(produkController::class)->prefix('produks')->group(function () {
        Route::get('', 'index')->name('produks');
        Route::get('create', 'create')->name('produks.create');
        Route::post('store', 'store')->name('produks.store');
        Route::get('show/{id}', 'show')->name('produks.show');
        Route::get('edit/{id}', 'edit')->name('produks.edit');
        Route::put('edit/{id}', 'update')->name('produks.update');
        Route::delete('destroy/{id}', 'destroy')->name('produks.destroy');
        Route::get('search','search')->name('produks');
    });

});

Route::controller(PelangganController::class)->prefix('pelanggans')->group(function () {
    Route::get('', 'index')->name('pelanggans');
    Route::get('create', 'create')->name('pelanggans.create');
    Route::post('store', 'store')->name('pelanggans.store');
    Route::get('show/{id}', 'show')->name('pelanggans.show');
    Route::get('edit/{id}', 'edit')->name('pelanggans.edit');
    Route::put('edit/{id}', 'update')->name('pelanggans.update');
    Route::delete('destroy/{id}', 'destroy')->name('pelanggans.destroy');
    Route::get('search','search')->name('pelanggans');
});

Route::controller(penjualanController::class)->prefix('penjualans')->group(function () {
    Route::get('', 'index')->name('penjualans');
    Route::get('create', 'create')->name('penjualans.create');
    Route::post('store', 'store')->name('penjualans.store');
    Route::get('show/{id}', 'show')->name('penjualans.show');
    Route::get('edit/{id}', 'edit')->name('penjualans.edit');
    Route::put('edit/{id}', 'update')->name('penjualans.update');
    Route::delete('destroy/{id}', 'destroy')->name('penjualans.destroy');
    Route::get('search','search')->name('penjualans');
});

Route::controller(pembayaranController::class)->prefix('pembayarans')->group(function () {
    Route::get('', 'index')->name('pembayarans');
    Route::get('create', 'create')->name('pembayarans.create');
    Route::post('store', 'store')->name('pembayarans.store');
    Route::get('show/{id}', 'show')->name('pembayarans.show');
    Route::get('edit/{id}', 'edit')->name('pembayarans.edit');
    Route::put('edit/{id}', 'update')->name('pembayarans.update');
    Route::delete('destroy/{id}', 'destroy')->name('pembayarans.destroy');
    Route::get('search','search')->name('pembayarans');
});

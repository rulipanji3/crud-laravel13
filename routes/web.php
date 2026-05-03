<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\AboutController;


Route::resource('/mobil', MobilController::class);
Route::get('/about', [AboutController::class, 'index'])->name('about.index');


Route::get('/', function () {
    return view('welcome');
});

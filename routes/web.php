<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatagoryController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('catagories', CatagoryController::class);
Route::get('/catagories/delete/{id}', [CatagoryController::class, 'confirmDelete']);

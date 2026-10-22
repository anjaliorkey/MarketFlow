<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/customer/home', [CustomerController::class, 'index'])
    ->name('customer.home');
<?php

use App\Http\Controllers\BillController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Auth;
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
    return redirect('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('customer', CustomerController::class);
Route::resource('products', ProductsController::class);
Route::resource('billing-management', BillController::class)->names('bill');
Route::get('/get-product-price', [ProductsController::class, 'getPrice'])->name('get-product-price');
Route::get('/download-pdf/{id}', [BillController::class, 'downloadPdf'])->name('download-pdf');

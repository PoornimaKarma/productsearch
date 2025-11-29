<?php

// use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductControllernew;
use  App\Http\Controllers\Newcontroller;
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
//  Route::get('/product', function () {
//      return view('product');
//  });
Route::get('/products',[ProductControllernew::class, 'index'])->name('products.index');

//Route::get('/product',[Newcontroller::class, 'index'])->name('product.index');


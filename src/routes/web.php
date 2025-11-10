<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MogitateController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/products',[MogitateController::class,'products']);
Route::get('/products/register',[MogitateController::class , 'register']);

Route::post('/register',[MogitateController::class, 'create']);
Route::match(['get','post'],'/products/detail/{productId}',[MogitateController::class , 'indetail']);
Route::post('/products/{productId}/update',[MogitateController::class,'update']);
Route::post('/products/{productId}/delete',[MogitateController::class,'delete']);
<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return response()->json(['status' => 'ok']);
});


// Route::post('/register',[AuthController::class,'register']);
// Route::post('/login',[AuthController::class,'login']);

// // Protected routes
// Route::group(['middleware' => ['auth:sanctum']], function () {
    
//     //user
//     Route::get('/user',[AuthController::class,'user']);
//     Route::post('/logout',[AuthController::class,'logout']);
// });
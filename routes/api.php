<?php

use App\Http\Controllers\API\PostController;
use App\Http\Controllers\authController;
use App\Http\Controllers\ForgetPasswordController;
use App\Http\Controllers\userController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('/post',PostController::class);

Route::post('/login',[authController::class, 'Login']);
Route::post('/register',[authController::class, 'Register']);
Route::post('/forgot-password',[ForgetPasswordController::class, 'ForgotPass']);
Route::post('/reset-password',[authController::class, 'ResetPass']);
Route::post('/logout',[authController::class, 'Logout'])->middleware('auth:sanctum');
Route::get('/user',[userController::class, 'getUser'])->middleware('auth:sanctum');

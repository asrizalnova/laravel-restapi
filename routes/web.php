<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
Route::get('/', function () {
    return view('home');
});

Route::get('/users', [UserController::class, 'indexWeb']);

Route::get('/users/add', [UserController::class, 'createWeb']);
Route::post('/users/add', [UserController::class, 'storeWeb']);

Route::get('/users/{id}', [UserController::class, 'showWeb']);


Route::prefix('api')->group(function () {
    Route::get('/users', [UserController::class, 'index']);        
    Route::get('/users/{id}', [UserController::class, 'showApi']); 
    Route::post('/users', [UserController::class, 'storeApi']);    
});

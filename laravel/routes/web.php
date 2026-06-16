<?php

use App\Http\Controllers\HotelController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hotels', [HotelController::class, 'getHotels']);
Route::get('/hotels/{id}', [HotelController::class, 'getHotelItem']);
Route::post('/hotels', [HotelController::class, 'createHotel'])->withoutMiddleware([VerifyCsrfToken::class]);
Route::patch('/hotels/{id}', [HotelController::class, 'updateHotel'])->withoutMiddleware([VerifyCsrfToken::class]);
Route::delete('/hotels/{id}', [HotelController::class, 'deleteHotel'])->withoutMiddleware([VerifyCsrfToken::class]);

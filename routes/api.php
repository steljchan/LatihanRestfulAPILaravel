<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookController;

// Route default Sanctum
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tambahkan routes API kamu di bawah ini
Route::apiResource('members', MemberController::class);
Route::apiResource('books', BookController::class);

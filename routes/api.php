<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Routes untuk Register dan Login (Bisa diakses tanpa login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Routes yang butuh Login (Protected menggunakan Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Route bawaan untuk cek profil user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Kamu bisa tambah route logout di sini nanti
    // Route::post('/logout', [AuthController::class, 'logout']);
});
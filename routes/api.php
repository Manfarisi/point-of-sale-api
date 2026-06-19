<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Auth Routes - Bisa diakses tanpa token (Publik)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// 2. Protected Routes - SEMUA yang ada di dalam sini WAJIB pakai Token Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Route bawaan untuk cek user login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Fitur Auth tambahan
    Route::get('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Master Data & Transaksi (Sekarang aman terpantau oleh Sanctum)
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('transactions', TransactionController::class)->except(['update']);

    // Reports

    Route::prefix('reports')->group(function () {
        Route::get('/summary',      [ReportController::class, 'summary']);
        Route::get('/sales-chart',  [ReportController::class, 'salesChart']);
        Route::get('/top-products', [ReportController::class, 'topProducts']);
        Route::get('/transactions', [ReportController::class, 'transactions']);
    });
});

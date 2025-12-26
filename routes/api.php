<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - LensMart Project
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES (Tanpa Login) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Melihat list dan detail produk bisa dilakukan tanpa login
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Route untuk akses gambar (tetap publik)
Route::get('product-image/{filename}', function ($filename) {
    $path = storage_path('app/public/images/' . $filename);
    if (file_exists($path)) {
        return response()->file($path);
    }
    return response()->json(['message' => 'Image not found'], 404);
});


// --- PROTECTED ROUTES (Wajib Login / Bearer Token) ---
Route::middleware('auth:api')->group(function () {
    
    // Auth & User Management
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']); // Tambahan untuk profil user
    Route::delete('/delete-account', [AuthController::class, 'deleteAccount']);

    // CRUD Produk Terproteksi
    // Hanya user login yang bisa Tambah, Edit, dan Hapus
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});
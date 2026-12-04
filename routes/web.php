<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Models\Producto;

Route::get('/', function () {
    $productos = Producto::all();
    return view('welcome', compact('productos'));
});

// Rutas públicas de autenticación (HU-05 y HU-07)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/forgot-password', [AuthController::class, 'showForgot']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Rutas protegidas por sesión (HU-06, HU-08, HU-09 y HU-02)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    
    // Gestión de usuarios (Sprint 1)
    Route::get('/usuarios', [AuthController::class, 'indexUsers']);
    Route::post('/usuarios', [AuthController::class, 'storeUser']);
    Route::patch('/usuarios/{id}/toggle', [AuthController::class, 'toggleUser']);

    // Catálogo y movimientos de stock (Sprint 2 - HU-09 y HU-02)
    Route::get('/inventario', [ProductoController::class, 'index']);
    Route::post('/inventario', [ProductoController::class, 'store']);
    Route::post('/inventario/{id}/movimiento', [ProductoController::class, 'registrarMovimiento']);
});

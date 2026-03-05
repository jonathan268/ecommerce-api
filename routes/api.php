<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\OAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Ici c'est pour l'authentification simple

Route::prefix('auth')->group(function () {
    Route::post('/register', [RegisteredUserController::class], 'register');
    Route::post('/login', [AuthenticatedSessionController::class], 'login');
    Route::post('/logout', [AuthenticatedSessionController::class], 'logout')->middleware('auth:sanctum');
});

// Ici c'est l'authentication avec google

Route::prefix('oauth')->group(function () {
    Route::get('{provider}/redirect', [OAuthController::class], 'redirect');
    Route::get('{provider}/callback', [OAuthController::class], 'callback');
});

// Ici ce sont les routes protégées

Route::middleware('auth:sanctum')->group(function () {

    // Routes pour l'administration
    Route::prefix('admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('products', ProductController::class);
    });

    // Routes pour les commandes, paiements et transactions
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::get('{order}', [OrderController::class, 'show']); 
    });

    // Routes pour les paiements
    Route::prefix('payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('{payment}', [PaymentController::class, 'show']);
    });

    // Routes pour les transactions
    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index']);
        Route::get('{transaction}', [TransactionController::class, 'show']);
    });
});

// Routes publiques pour les produits
Route::prefix('shop')->group(function () {
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{product}', [ProductController::class, 'show']);
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;

// ── Public Routes ─────────────────────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ── Protected Routes ──────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);

    // Branches
    Route::apiResource('branches', BranchController::class);

    // Clients
    Route::apiResource('clients', ClientController::class);

    // Events
    Route::apiResource('events', EventController::class);

    // Contracts (read only)
    Route::get('contracts', [ContractController::class, 'index']);
    Route::get('contracts/{contract}', [ContractController::class, 'show']);

    // Payments (no delete/update)
    Route::get('payments', [PaymentController::class, 'index']);
    Route::post('payments', [PaymentController::class, 'store']);
    Route::get('payments/{payment}', [PaymentController::class, 'show']);

    // Expenses
    Route::apiResource('expenses', ExpenseController::class);

    // Inventory
    Route::get('inventory', [InventoryController::class, 'index']);
    Route::post('inventory', [InventoryController::class, 'store']);
    Route::post('inventory/{inventoryItem}/operations', [InventoryController::class, 'addOperation']);
    Route::delete('inventory/{inventoryItem}', [InventoryController::class, 'destroy']);
});
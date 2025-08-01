<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\DonationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Public campaign routes
Route::get('/campaigns', [CampaignController::class, 'index']);
Route::get('/campaigns/{campaign}/donations', [DonationController::class, 'campaignDonations']);

// Public categories route
Route::get('/categories', function () {
    $categories = \App\Models\Category::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->orderBy('name', 'asc')
        ->get(['id', 'name', 'description']);
    
    return response()->json([
        'categories' => $categories
    ]);
});

// Public donation routes
Route::get('/donations/statistics', [DonationController::class, 'statistics']);

// Protected donation routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/donations', [DonationController::class, 'store']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);

    // Campaign management (authenticated users) - Specific routes first
    Route::get('/campaigns/my', [CampaignController::class, 'myCampaigns']);
    Route::post('/campaigns', [CampaignController::class, 'store']);
    
    // Donation routes (protected)
    Route::get('/donations', [DonationController::class, 'index']);
    Route::get('/donations/{donation}', [DonationController::class, 'show']);

    // Admin routes (admin only)
    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/activity', [AdminController::class, 'activity']);

        // User management
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/users/pending', [AdminController::class, 'pendingUsers']);
        Route::post('/users', [AdminController::class, 'createUser']);
        Route::put('/users/{user}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
        Route::put('/users/{user}/status', [AdminController::class, 'updateUserStatus']);
        Route::put('/users/{user}/approve', [AdminController::class, 'approveUser']);

        // Campaign management (admin view)
        Route::get('/campaigns', [CampaignController::class, 'adminIndex']);

        // Settings
        Route::get('/settings', [AdminController::class, 'settings']);
        Route::put('/settings', [AdminController::class, 'updateSettings']);

        // Reports
        Route::get('/reports/summary', [AdminController::class, 'reportsSummary']);
        Route::get('/reports/top-campaigns', [AdminController::class, 'reportsTopCampaigns']);
        Route::get('/reports/activity', [AdminController::class, 'reportsActivity']);
        Route::get('/reports/donations', [AdminController::class, 'donationReports']);
    });
});

// Campaign parameterized routes (must come after specific routes)
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show']);
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update']);
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy']);
});

// Health check route
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
}); 
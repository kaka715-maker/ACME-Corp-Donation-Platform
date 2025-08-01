<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Simple login route for API authentication redirects
Route::get('/login', function () {
    return response()->json([
        'message' => 'Authentication required. Please login via API.',
        'login_url' => '/api/auth/login'
    ], 401);
})->name('login');
<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "Testing API endpoints...\n";

// Test 1: Check if admin user exists
$admin = User::where('role', 'admin')->first();
if ($admin) {
    echo "✓ Admin user found: {$admin->email}\n";
} else {
    echo "✗ No admin user found\n";
}

// Test 2: Check total users
$totalUsers = User::count();
echo "✓ Total users: {$totalUsers}\n";

// Test 3: Check pending users
$pendingUsers = User::where('is_active', false)->count();
echo "✓ Pending users: {$pendingUsers}\n";

echo "API test completed!\n"; 
<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== Testing Backend Filters ===\n";

// Test 1: Get all users
echo "\n1. All users:\n";
$allUsers = User::all();
echo "Total users: " . $allUsers->count() . "\n";
foreach ($allUsers as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

// Test 2: Filter by role = admin
echo "\n2. Admin users only:\n";
$adminUsers = User::where('role', 'admin')->get();
echo "Admin users count: " . $adminUsers->count() . "\n";
foreach ($adminUsers as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

// Test 3: Filter by status = active (true)
echo "\n3. Active users only:\n";
$activeUsers = User::where('is_active', true)->get();
echo "Active users count: " . $activeUsers->count() . "\n";
foreach ($activeUsers as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

// Test 4: Filter by role = admin AND status = active
echo "\n4. Admin AND Active users:\n";
$adminActiveUsers = User::where('role', 'admin')->where('is_active', true)->get();
echo "Admin + Active users count: " . $adminActiveUsers->count() . "\n";
foreach ($adminActiveUsers as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

// Test 5: Test the exact query from AdminController
echo "\n5. Testing AdminController query:\n";
$query = User::with(['campaigns', 'donations']);
$query->where('role', 'admin');
$query->where('is_active', true);
$users = $query->latest()->get();
echo "AdminController query result count: " . $users->count() . "\n";
foreach ($users as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

echo "\n=== End Testing ===\n"; 
<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== Complete Flow Test ===\n";

// Test 1: Check if admin user exists
$admin = User::where('role', 'admin')->first();
if ($admin) {
    echo "✓ Admin user found: {$admin->email}\n";
    echo "  - Employee ID: {$admin->employee_id}\n";
    echo "  - Role: {$admin->role}\n";
    echo "  - Active: " . ($admin->is_active ? 'Yes' : 'No') . "\n";
} else {
    echo "✗ No admin user found\n";
}

// Test 2: Check total users
$totalUsers = User::count();
echo "✓ Total users: {$totalUsers}\n";

// Test 3: Check pending users
$pendingUsers = User::where('is_active', false)->count();
echo "✓ Pending users: {$pendingUsers}\n";

// Test 4: Check active users
$activeUsers = User::where('is_active', true)->count();
echo "✓ Active users: {$activeUsers}\n";

// Test 5: Check employee users
$employeeUsers = User::where('role', 'employee')->count();
echo "✓ Employee users: {$employeeUsers}\n";

// Test 6: List all users
echo "\n=== All Users ===\n";
$users = User::all();
foreach ($users as $user) {
    echo "- {$user->first_name} {$user->last_name} ({$user->email})\n";
    echo "  Role: {$user->role}, Active: " . ($user->is_active ? 'Yes' : 'No') . "\n";
}

echo "\n=== Test Completed ===\n";
echo "To test the frontend:\n";
echo "1. Start backend: php artisan serve --host=0.0.0.0 --port=8000\n";
echo "2. Start frontend: yarn dev --host\n";
echo "3. Login with: admin@acme.com / password\n";
echo "4. Go to: /admin/users\n"; 
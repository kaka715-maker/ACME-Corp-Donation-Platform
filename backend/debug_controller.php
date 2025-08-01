<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Http\Controllers\Api\AdminController;
use Illuminate\Http\Request;

echo "=== Debugging AdminController ===\n";

// Test 1: Check if the controller method exists
$controller = new AdminController();
echo "Controller created successfully\n";

// Test 2: Create a mock request with filters
$request = new Request();
$request->merge([
    'role' => 'admin',
    'status' => '1'
]);

echo "Request parameters:\n";
echo "- role: " . $request->role . "\n";
echo "- status: " . $request->status . "\n";
echo "- boolean status: " . ($request->boolean('status') ? 'true' : 'false') . "\n";

// Test 3: Test the query logic directly
echo "\n=== Testing Query Logic ===\n";
$query = User::with(['campaigns', 'donations']);

echo "Initial query count: " . $query->count() . "\n";

// Apply role filter
if ($request->has('role')) {
    echo "Applying role filter: " . $request->role . "\n";
    $query->where('role', $request->role);
    echo "After role filter count: " . $query->count() . "\n";
}

// Apply status filter
if ($request->has('status')) {
    echo "Applying status filter: " . $request->status . " (boolean: " . ($request->boolean('status') ? 'true' : 'false') . ")\n";
    $query->where('is_active', $request->boolean('status'));
    echo "After status filter count: " . $query->count() . "\n";
}

// Get final results
$users = $query->latest()->get();
echo "Final query results: " . $users->count() . " users\n";

foreach ($users as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Role: {$user->role}, Active: " . ($user->is_active ? 'true' : 'false') . "\n";
}

echo "\n=== End Debug ===\n"; 
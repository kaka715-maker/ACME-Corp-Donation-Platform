<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Http\Controllers\Api\AdminController;
use Illuminate\Http\Request;

echo "=== Testing API Response ===\n";

// Create a mock request
$request = new Request();
$request->merge([
    'role' => 'admin',
    'status' => '1'
]);

echo "Request parameters:\n";
echo "- role: " . $request->role . "\n";
echo "- status: " . $request->status . "\n";
echo "- boolean status: " . ($request->boolean('status') ? 'true' : 'false') . "\n";

// Create controller and call the method
$controller = new AdminController();
$response = $controller->users($request);

echo "\nResponse status: " . $response->getStatusCode() . "\n";
echo "Response data:\n";
$data = json_decode($response->getContent(), true);
print_r($data);

echo "\n=== End Testing ===\n"; 
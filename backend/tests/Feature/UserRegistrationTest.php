<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can register', function () {
    $userData = [
        'employee_id' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@acme.com',
        'department' => 'Engineering',
        'position' => 'Software Engineer',
        'phone' => '+1234567890',
        'bio' => 'Passionate about technology',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ];

    $response = $this->postJson('/api/auth/register', $userData);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'user' => [
                'id',
                'employee_id',
                'first_name',
                'last_name',
                'email',
                'role',
                'is_active',
            ]
        ]);

    $this->assertDatabaseHas('users', [
        'employee_id' => 'EMP001',
        'email' => 'john.doe@acme.com',
        'role' => 'employee',
        'is_active' => false,
    ]);
});

test('registered user cannot login until approved', function () {
    $user = User::factory()->create([
        'is_active' => false,
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('admin can approve user', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $pendingUser = User::factory()->create([
        'is_active' => false,
    ]);

    $response = $this->actingAs($admin)
        ->putJson("/api/admin/users/{$pendingUser->id}/approve");

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'User approved successfully',
        ]);

    $this->assertDatabaseHas('users', [
        'id' => $pendingUser->id,
        'is_active' => true,
    ]);
});

test('admin can create user directly', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $userData = [
        'employee_id' => 'EMP002',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.smith@acme.com',
        'department' => 'Marketing',
        'position' => 'Marketing Manager',
        'role' => 'employee',
        'is_active' => true,
        'password' => 'password123',
    ];

    $response = $this->actingAs($admin)
        ->postJson('/api/admin/users', $userData);

    $response->assertStatus(201)
        ->assertJson([
            'message' => 'User created successfully',
        ]);

    $this->assertDatabaseHas('users', [
        'employee_id' => 'EMP002',
        'email' => 'jane.smith@acme.com',
        'is_active' => true,
    ]);
});

test('admin can update user', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $user = User::factory()->create();

    $updateData = [
        'employee_id' => $user->employee_id,
        'first_name' => 'Updated',
        'last_name' => 'Name',
        'email' => 'updated@acme.com',
        'department' => 'Updated Department',
        'position' => 'Updated Position',
        'role' => 'admin',
        'is_active' => true,
    ];

    $response = $this->actingAs($admin)
        ->putJson("/api/admin/users/{$user->id}", $updateData);

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'User updated successfully',
        ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'first_name' => 'Updated',
        'last_name' => 'Name',
        'email' => 'updated@acme.com',
        'role' => 'admin',
    ]);
});

test('admin can delete user', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $user = User::factory()->create();

    $response = $this->actingAs($admin)
        ->deleteJson("/api/admin/users/{$user->id}");

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'User deleted successfully',
        ]);

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
});

test('admin cannot delete themselves', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $response = $this->actingAs($admin)
        ->deleteJson("/api/admin/users/{$admin->id}");

    $response->assertStatus(400)
        ->assertJson([
            'message' => 'You cannot delete your own account.',
        ]);

    $this->assertDatabaseHas('users', [
        'id' => $admin->id,
    ]);
});

test('registration validation', function () {
    $response = $this->postJson('/api/auth/register', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors([
            'employee_id',
            'first_name',
            'last_name',
            'email',
            'password',
        ]);
});

test('duplicate employee id registration', function () {
    User::factory()->create([
        'employee_id' => 'EMP001',
    ]);

    $userData = [
        'employee_id' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@acme.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ];

    $response = $this->postJson('/api/auth/register', $userData);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['employee_id']);
}); 
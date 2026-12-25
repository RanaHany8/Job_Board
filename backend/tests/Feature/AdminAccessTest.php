<?php

use App\Enums\UserRole;
use App\Models\User;

it('does not allow public registration as an administrator', function () {
    $this->postJson('/api/register', [
        'name' => 'Potential Admin',
        'email' => 'potential-admin@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => UserRole::Admin->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('role');

    expect(User::count())->toBe(0);
});

it('requires authentication for administrator endpoints', function () {
    $this->getJson('/api/dashboard')->assertUnauthorized();
});

it('denies administrator endpoints to non-administrator users', function () {
    $candidate = User::factory()->create([
        'role' => UserRole::Candidate->value,
    ]);

    $this->actingAs($candidate, 'sanctum')
        ->getJson('/api/dashboard')
        ->assertForbidden();
});

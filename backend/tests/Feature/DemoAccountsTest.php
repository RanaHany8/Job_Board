<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DemoAccountsSeeder;

it('seeds demo accounts that can sign in with the credentials shown in the UI', function () {
    app(DemoAccountsSeeder::class)->run();

    $accounts = [
        ['employer@jobboard.demo', UserRole::Employer],
        ['candidate@jobboard.demo', UserRole::Candidate],
        ['admin@jobboard.demo', UserRole::Admin],
    ];

    foreach ($accounts as [$email, $role]) {
        $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'Demo@12345',
        ])
            ->assertOk()
            ->assertJsonPath('user.email', $email)
            ->assertJsonPath('user.role', $role->value)
            ->assertJsonStructure(['token']);
    }

    expect(User::whereIn('email', array_column($accounts, 0))->count())->toBe(3);
});

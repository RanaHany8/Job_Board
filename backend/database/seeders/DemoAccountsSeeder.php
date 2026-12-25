<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo accounts may only be seeded in local or testing environments.');
        }

        $accounts = [
            ['name' => 'Demo Employer', 'email' => 'employer@jobboard.demo', 'role' => UserRole::Employer],
            ['name' => 'Demo Candidate', 'email' => 'candidate@jobboard.demo', 'role' => UserRole::Candidate],
            ['name' => 'Demo Admin', 'email' => 'admin@jobboard.demo', 'role' => UserRole::Admin],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('Demo@12345'),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}

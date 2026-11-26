<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'first_name'        => 'SuperAdmin',
                'last_name'         => 'account',
                'email'             => 'nelvin@mercury.co.zm',
                'password'          => 'password123',
                'role'              => 'super_admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ],
            [
                'first_name'        => 'Admin',
                'last_name'         => 'account',
                'email'             => 'admin@mercury.co.zm',
                'password'          => 'password123',
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ],
        ];

        $this->command->info('🔐 Seeding admin accounts...');
        $this->command->newLine();

        foreach ($accounts as $data) {
            /** @var User $user */
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'uuid'              => Str::uuid()->toString(),
                    'first_name'        => $data['first_name'],
                    'last_name'         => $data['last_name'],
                    'password'          => Hash::make($data['password']),
                    'role'              => $data['role'],
                    'is_active'         => $data['is_active'],
                    'email_verified_at' => $data['email_verified_at'],
                ]
            );

            $icon = $user->role === 'super_admin' ? '👑' : '🛡️';
            $this->command->info("{$icon} {$user->role} created successfully!");
            $this->command->info("   📧 Email:    {$user->email}");
            $this->command->info("   🔑 Password: {$data['password']}");
            $this->command->info("   🆔 UUID:     {$user->uuid}");
            $this->command->newLine();
        }

        $this->command->info('✅ All admin accounts have been seeded.');
    }
}
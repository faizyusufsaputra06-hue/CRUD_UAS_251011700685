<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('auth.admin.password');

        if (app()->environment('production') && blank($password)) {
            throw new RuntimeException('Set ADMIN_PASSWORD as a Wasmer secret before running the production seeder.');
        }

        $password = filled($password) ? (string) $password : 'MrtDemo123!';
        $username = (string) config('auth.admin.username', 'admin');

        User::updateOrCreate(
            ['username' => $username],
            [
                'name' => 'Faiz Yusuf Saputra',
                'email' => (string) config('auth.admin.email', 'admin@jalur-mrt.local'),
                'password' => Hash::make($password),
            ],
        );
    }
}

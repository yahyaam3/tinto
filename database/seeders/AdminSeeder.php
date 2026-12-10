<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Define ADMIN_PASSWORD antes de ejecutar el seeder de administrador.');
        }

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@tintoreria.com')],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );
    }
}

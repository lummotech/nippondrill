<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_DEV_EMAIL', 'dev@nippondrill.local');
        $password = (string) env('ADMIN_DEV_PASSWORD', 'password123');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Developer Admin',
                'password' => $password,
                'is_admin' => true,
            ]
        );
    }
}

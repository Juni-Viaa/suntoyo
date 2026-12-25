<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@suntoyo.com'],
            [
                'name' => 'Admin Suntoyo',
                'password' => 'admin123',
                'is_admin' => true,
            ],
        );
    }
}

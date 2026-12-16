<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminPscSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'adminpsc'],
            [
                'name' => 'Admin PSC',
                'email' => 'adminpsc@sikap.local',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'adminpsc123')),
            ]
        );
    }
}

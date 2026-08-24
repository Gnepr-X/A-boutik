<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@aboutik.ci'],
            [
                'name' => 'Admin',
                'password' => Hash::make('123456789'),
            ]
        );
    }
}
<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SuperAdmin::firstOrCreate(
            ['email' => 'superadmin@projecthub.com'],
            [
                'name' => 'Master Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create superadmin user
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@eventmanagement.com',
            'phone' => '+62812345678',
            'role' => 'superadmin',
            'is_active' => true,
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        echo "Superadmin created successfully!\n";
        echo "Email: admin@eventmanagement.com\n";
        echo "Password: password123\n";
    }
}

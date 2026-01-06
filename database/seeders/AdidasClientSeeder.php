<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Client;

class AdidasClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder creates the Adidas client account.
     */
    public function run(): void
    {
        $this->command->info('Creating Adidas client account...');

        // Check if Adidas client already exists
        $existingUser = User::where('email', 'adidas@eventmanagement.com')->first();
        
        if ($existingUser) {
            $this->command->warn('Adidas client account already exists!');
            $this->command->info("Email: adidas@eventmanagement.com");
            return;
        }

        // Create user account
        $user = User::create([
            'name' => 'Adidas',
            'email' => 'adidas@eventmanagement.com',
            'password' => Hash::make('password'), // Change this to a secure password
            'role' => 'client',
        ]);

        // Create client record
        $client = Client::create([
            'user_id' => $user->id,
            'company_name' => 'Adidas',
            'contact_person' => 'Adidas Event Manager',
            'contact_email' => 'adidas@eventmanagement.com',
            'contact_phone' => null, // Add phone if needed
            'address' => null, // Add address if needed
            'is_active' => true,
        ]);

        $this->command->info('');
        $this->command->info('✅ Adidas client account created successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('   Email: adidas@eventmanagement.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->warn('⚠️  IMPORTANT: Change the password after first login!');
        $this->command->info('');
    }
}


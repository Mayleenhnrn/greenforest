<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'user' => [
                    'name' => 'PT Teknologi Maju',
                    'email' => 'admin@teknologimaju.com',
                    'phone' => '021-12345678',
                    'role' => 'client',
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ],
                'client' => [
                    'company_name' => 'PT Teknologi Maju Indonesia',
                    'contact_person' => 'Budi Santoso',
                    'contact_email' => 'budi@teknologimaju.com',
                    'contact_phone' => '021-12345678',
                    'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                    'is_active' => true,
                ]
            ],
            [
                'user' => [
                    'name' => 'Bank Mandiri',
                    'email' => 'event@bankmandiri.co.id',
                    'phone' => '021-87654321',
                    'role' => 'client',
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ],
                'client' => [
                    'company_name' => 'PT Bank Mandiri (Persero) Tbk',
                    'contact_person' => 'Siti Nurhaliza',
                    'contact_email' => 'siti.nurhaliza@bankmandiri.co.id',
                    'contact_phone' => '021-87654321',
                    'address' => 'Jl. Jenderal Gatot Subroto Kav. 36-38, Jakarta Selatan',
                    'is_active' => true,
                ]
            ],
            [
                'user' => [
                    'name' => 'Universitas Indonesia',
                    'email' => 'events@ui.ac.id',
                    'phone' => '021-78849001',
                    'role' => 'client',
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ],
                'client' => [
                    'company_name' => 'Universitas Indonesia',
                    'contact_person' => 'Dr. Ahmad Wijaya',
                    'contact_email' => 'ahmad.wijaya@ui.ac.id',
                    'contact_phone' => '021-78849001',
                    'address' => 'Kampus UI Depok, Jawa Barat 16424',
                    'is_active' => true,
                ]
            ],
            [
                'user' => [
                    'name' => 'Gojek Indonesia',
                    'email' => 'corporate@gojek.com',
                    'phone' => '021-50959595',
                    'role' => 'client',
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ],
                'client' => [
                    'company_name' => 'PT Aplikasi Karya Anak Bangsa (Gojek)',
                    'contact_person' => 'Maya Sari',
                    'contact_email' => 'maya.sari@gojek.com',
                    'contact_phone' => '021-50959595',
                    'address' => 'Jl. Iskandarsyah II No. 2, Jakarta Selatan',
                    'is_active' => true,
                ]
            ],
            [
                'user' => [
                    'name' => 'Shopee Indonesia',
                    'email' => 'events@shopee.co.id',
                    'phone' => '021-39708888',
                    'role' => 'client',
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ],
                'client' => [
                    'company_name' => 'PT Shopee International Indonesia',
                    'contact_person' => 'Rina Kusuma',
                    'contact_email' => 'rina.kusuma@shopee.co.id',
                    'contact_phone' => '021-39708888',
                    'address' => 'Jl. Jenderal Sudirman Kav. 25, Jakarta Pusat',
                    'is_active' => true,
                ]
            ]
        ];

        foreach ($clients as $clientData) {
            // Create user first
            $user = User::create($clientData['user']);

            // Then create client with user_id
            $clientData['client']['user_id'] = $user->id;
            Client::create($clientData['client']);

            $this->command->info("Created client: {$clientData['client']['company_name']}");
        }
    }
}

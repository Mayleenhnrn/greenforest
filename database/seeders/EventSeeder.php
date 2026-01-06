<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Client::all();

        if ($clients->isEmpty()) {
            $this->command->error('No clients found. Please run ClientSeeder first.');
            return;
        }

        $events = [
            [
                'client_id' => $clients->where('company_name', 'PT Teknologi Maju Indonesia')->first()->id,
                'name' => 'Tech Innovation Summit 2024',
                'description' => 'Annual technology innovation summit featuring latest trends in AI, blockchain, and IoT.',
                'event_date' => now()->addDays(30),
                'venue' => 'Jakarta Convention Center',
                'venue_address' => 'Jl. Gatot Subroto, Jakarta Pusat',
                'registration_fields' => [
                    ['name' => 'name', 'type' => 'text'],
                    ['name' => 'email', 'type' => 'email'],
                    ['name' => 'division', 'type' => 'select'],
                    ['name' => 'phone', 'type' => 'text'],
                    ['name' => 'company', 'type' => 'text']
                ],
                'registration_start' => now(),
                'registration_end' => now()->addDays(25),
                'is_active' => true,
                'allow_registration' => true,
                'max_participants' => 500,
                'instructions' => 'Please bring your ID card and business card for networking.',
            ],
            [
                'client_id' => $clients->where('company_name', 'PT Bank Mandiri (Persero) Tbk')->first()->id,
                'name' => 'Digital Banking Workshop',
                'description' => 'Workshop on digital transformation in banking industry.',
                'event_date' => now()->addDays(15),
                'venue' => 'Mandiri Learning Center',
                'venue_address' => 'Jl. Jenderal Gatot Subroto Kav. 36-38, Jakarta Selatan',
                'registration_fields' => [
                    ['name' => 'name', 'type' => 'text'],
                    ['name' => 'email', 'type' => 'email'],
                    ['name' => 'division', 'type' => 'select'],
                    ['name' => 'phone', 'type' => 'text'],
                    ['name' => 'company', 'type' => 'text'],
                    ['name' => 'category', 'type' => 'text']
                ],
                'registration_start' => now()->subDays(5),
                'registration_end' => now()->addDays(10),
                'is_active' => true,
                'allow_registration' => true,
                'max_participants' => 100,
                'instructions' => 'Laptop required for hands-on sessions.',
            ],
            [
                'client_id' => $clients->where('company_name', 'Universitas Indonesia')->first()->id,
                'name' => 'Academic Excellence Conference',
                'description' => 'International conference on academic excellence and research innovation.',
                'event_date' => now()->addDays(45),
                'venue' => 'UI Auditorium',
                'venue_address' => 'Kampus UI Depok, Jawa Barat 16424',
                'registration_fields' => [
                    ['name' => 'name', 'type' => 'text'],
                    ['name' => 'email', 'type' => 'email'],
                    ['name' => 'division', 'type' => 'select'],
                    ['name' => 'phone', 'type' => 'text'],
                    ['name' => 'company', 'type' => 'text'],
                    ['name' => 'category', 'type' => 'text']
                ],
                'registration_start' => now()->addDays(5),
                'registration_end' => now()->addDays(40),
                'is_active' => true,
                'allow_registration' => false, // Will be enabled after roster upload
                'max_participants' => 300,
                'instructions' => 'Academic dress code required for formal sessions.',
            ],
            [
                'client_id' => $clients->where('company_name', 'PT Aplikasi Karya Anak Bangsa (Gojek)')->first()->id,
                'name' => 'Gojek Developer Meetup',
                'description' => 'Monthly developer meetup discussing latest tech stack and best practices.',
                'event_date' => now()->addDays(7),
                'venue' => 'Gojek HQ',
                'venue_address' => 'Jl. Iskandarsyah II No. 2, Jakarta Selatan',
                'registration_fields' => [
                    ['name' => 'name', 'type' => 'text'],
                    ['name' => 'email', 'type' => 'email'],
                    ['name' => 'division', 'type' => 'select'],
                    ['name' => 'phone', 'type' => 'text'],
                    ['name' => 'company', 'type' => 'text']
                ],
                'registration_start' => now()->subDays(10),
                'registration_end' => now()->addDays(5),
                'is_active' => true,
                'allow_registration' => true,
                'max_participants' => 150,
                'instructions' => 'Bring your laptop for coding sessions.',
            ],
            [
                'client_id' => $clients->where('company_name', 'PT Shopee International Indonesia')->first()->id,
                'name' => 'E-commerce Growth Seminar',
                'description' => 'Seminar on e-commerce growth strategies and digital marketing.',
                'event_date' => now()->addDays(20),
                'venue' => 'Shopee Office',
                'venue_address' => 'Jl. Jenderal Sudirman Kav. 25, Jakarta Pusat',
                'registration_fields' => [
                    ['name' => 'name', 'type' => 'text'],
                    ['name' => 'email', 'type' => 'email'],
                    ['name' => 'division', 'type' => 'select'],
                    ['name' => 'phone', 'type' => 'text'],
                    ['name' => 'company', 'type' => 'text'],
                    ['name' => 'category', 'type' => 'text']
                ],
                'registration_start' => now(),
                'registration_end' => now()->addDays(18),
                'is_active' => true,
                'allow_registration' => true,
                'max_participants' => 200,
                'instructions' => 'Business attire required.',
            ],
        ];

        foreach ($events as $eventData) {
            $eventData['slug'] = Str::slug($eventData['name']);

            $event = Event::create($eventData);

            $this->command->info("Created event: {$event->name}");
        }
    }
}

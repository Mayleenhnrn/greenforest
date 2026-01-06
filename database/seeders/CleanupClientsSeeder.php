<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Client;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Competition;
use App\Models\CompetitionScore;

class CleanupClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder removes all existing client users and their associated data,
     * while preserving the superadmin account.
     */
    public function run(): void
    {
        $this->command->info('Starting client cleanup process...');

        DB::beginTransaction();

        try {
            // Get all client users (excluding superadmin)
            $clientUsers = User::where('role', 'client')->get();
            
            if ($clientUsers->isEmpty()) {
                $this->command->info('No client users found to delete.');
                DB::commit();
                return;
            }

            $this->command->info("Found {$clientUsers->count()} client user(s) to delete.");

            foreach ($clientUsers as $user) {
                $this->command->info("Processing client: {$user->name} ({$user->email})");

                // Get the client record
                $client = Client::where('user_id', $user->id)->first();

                if ($client) {
                    // Get all events for this client
                    $events = Event::where('client_id', $client->id)->get();

                    foreach ($events as $event) {
                        $this->command->info("  - Deleting event: {$event->name}");

                        // Delete competition scores for this event
                        $competitions = Competition::where('event_id', $event->id)->get();
                        foreach ($competitions as $competition) {
                            CompetitionScore::where('competition_id', $competition->id)->delete();
                            $this->command->info("    - Deleted competition scores for: {$competition->name}");
                        }

                        // Delete competitions
                        Competition::where('event_id', $event->id)->delete();
                        $this->command->info("    - Deleted competitions");

                        // Delete participants
                        $participantCount = Participant::where('event_id', $event->id)->count();
                        Participant::where('event_id', $event->id)->delete();
                        $this->command->info("    - Deleted {$participantCount} participant(s)");

                        // Delete the event
                        $event->delete();
                    }

                    // Delete the client record
                    $client->delete();
                    $this->command->info("  - Deleted client record");
                }

                // Delete the user account
                $user->delete();
                $this->command->info("  - Deleted user account");
            }

            DB::commit();

            $this->command->info('');
            $this->command->info('✅ Client cleanup completed successfully!');
            $this->command->info("   - Deleted {$clientUsers->count()} client user(s)");
            $this->command->info('   - Superadmin account preserved');
            $this->command->info('');
            $this->command->info('Next steps:');
            $this->command->info('1. Create a new client account for Adidas');
            $this->command->info('2. Use the registration form or admin panel to create the client');
            $this->command->info('');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error during cleanup: ' . $e->getMessage());
            $this->command->error('Transaction rolled back. No changes were made.');
            throw $e;
        }
    }
}


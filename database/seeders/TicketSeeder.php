<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all events
        $events = Event::all();

        foreach ($events as $event) {
            // Create early bird ticket for each event
            Ticket::create([
                'event_id' => $event->id,
                'name' => 'Early Bird Ticket',
                'description' => 'Limited availability early bird tickets at a discounted price.',
                'price' => rand(0, 1) ? 50000 : 0, // 50% chance of being free
                'quantity' => rand(20, 50),
                'sold' => rand(0, 10),
                'type' => rand(0, 1) ? 'paid' : 'free',
                'sales_start' => $event->start_date->copy()->subDays(30),
                'sales_end' => $event->start_date->copy()->subDays(15),
                'is_active' => true
            ]);

            // Create regular ticket
            Ticket::create([
                'event_id' => $event->id,
                'name' => 'Regular Ticket',
                'description' => 'Standard admission ticket to the event.',
                'price' => rand(0, 1) ? 75000 : 0,
                'quantity' => rand(50, 100),
                'sold' => rand(0, 20),
                'type' => rand(0, 1) ? 'paid' : 'free',
                'sales_start' => $event->start_date->copy()->subDays(30),
                'sales_end' => $event->start_date->copy()->subDays(1),
                'is_active' => true
            ]);

            // Create VIP ticket for some events
            if (rand(0, 1)) {
                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'VIP Ticket',
                    'description' => 'Premium ticket with additional benefits like priority seating and exclusive merchandise.',
                    'price' => 150000,
                    'quantity' => rand(10, 20),
                    'sold' => rand(0, 5),
                    'type' => 'paid',
                    'sales_start' => $event->start_date->copy()->subDays(30),
                    'sales_end' => $event->start_date->copy()->subDays(5),
                    'is_active' => true
                ]);
            }
        }
    }
}

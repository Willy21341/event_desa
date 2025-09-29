<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Just add a single event for testing
        Event::create([
            'title' => 'Festival Budaya Tradisional 2024',
            'slug' => 'festival-budaya-tradisional-2024',
            'description' => 'Nikmati pengalaman budaya yang tak terlupakan dengan pertunjukan tari tradisional, kuliner khas daerah, dan berbagai kompetisi menarik.',
            'location' => 'Lapangan Desa Wisata',
            'start_date' => '2024-12-15 08:00:00',
            'end_date' => '2024-12-17 22:00:00',
            'max_participants' => 500,
            'current_participants' => 0,
            'contact_email' => 'info@desawisata.com',
            'contact_phone' => '+628123456789',
            'category' => 'Budaya',
            'is_active' => true,
        ]);
    }
}

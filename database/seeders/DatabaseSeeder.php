<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Gallery;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Location::insert([
            [
                'name' => 'Kimmy Kost A',
                'floors' => 3,
                'rooms' => 20,
                'description' => 'Lokasi strategis dekat kampus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kimmy Kost B',
                'floors' => 3,
                'rooms' => 20,
                'description' => 'Lingkungan nyaman dan aman.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kimmy Kost C',
                'floors' => 4,
                'rooms' => 30,
                'description' => 'Fasilitas lengkap dan modern.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Testimonial::insert([
            ['name' => 'Andini', 'review' => 'Kostnya sangat nyaman dan aman.', 'rating' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rani', 'review' => 'Bersih dan fasilitas lengkap.', 'rating' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sinta', 'review' => 'Lokasi strategis dekat kampus.', 'rating' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);

        for ($i = 1; $i <= 9; $i++) {
            Gallery::create([
                'image' => "https://picsum.photos/400?random=$i",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

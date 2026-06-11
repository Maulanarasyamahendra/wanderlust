<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Users
        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $users[] = \App\Models\User::firstOrCreate([
                'email' => "user{$i}@example.com"
            ], [
                'name' => "Dummy User {$i}",
                'email' => "user{$i}@example.com",
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'user'
            ]);
        }

        // 2. Create Destinations
        $destinations = [
            ['name' => 'Bali', 'location' => 'Indonesia', 'description' => 'Pulau Dewata yang indah.', 'status' => 'active'],
            ['name' => 'Lombok', 'location' => 'Indonesia', 'description' => 'Pantai eksotis dan Gunung Rinjani.', 'status' => 'active'],
            ['name' => 'Raja Ampat', 'location' => 'Papua', 'description' => 'Surga bawah laut di Timur Indonesia.', 'status' => 'active'],
            ['name' => 'Kyoto', 'location' => 'Jepang', 'description' => 'Kota budaya dan kuil tradisional.', 'status' => 'active'],
            ['name' => 'Paris', 'location' => 'Prancis', 'description' => 'Kota romantis dengan menara Eiffel.', 'status' => 'active'],
        ];

        $tripPackages = [];
        foreach ($destinations as $dest) {
            $createdDest = \App\Models\Destination::firstOrCreate(['name' => $dest['name']], $dest);

            // 3. Create Trip Packages for each destination
            $package1 = \App\Models\TripPackage::firstOrCreate([
                'package_name' => 'Eksplorasi ' . $dest['name'],
            ], [
                'destination_id' => $createdDest->id,
                'package_name' => 'Eksplorasi ' . $dest['name'],
                'description' => 'Jelajahi keindahan ' . $dest['name'] . ' dalam paket eksklusif 4 hari 3 malam bersama pemandu profesional kami.',
                'price' => rand(2500000, 15000000),
                'duration_days' => 4,
                'max_participants' => 10,
                'available_date' => now()->addDays(rand(1, 10)),
                'end_date' => now()->addDays(rand(15, 30)),
                'status' => 'available',
            ]);
            $tripPackages[] = $package1;
            
            $package2 = \App\Models\TripPackage::firstOrCreate([
                'package_name' => 'Liburan Singkat ' . $dest['name'],
            ], [
                'destination_id' => $createdDest->id,
                'package_name' => 'Liburan Singkat ' . $dest['name'],
                'description' => 'Nikmati liburan singkat dan padat di ' . $dest['name'] . ' selama akhir pekan.',
                'price' => rand(1500000, 5000000),
                'duration_days' => 2,
                'max_participants' => 20,
                'available_date' => now()->addDays(rand(1, 5)),
                'end_date' => now()->addDays(rand(10, 20)),
                'status' => 'available',
            ]);
            $tripPackages[] = $package2;
        }

        // 4. Create Bookings
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        foreach ($users as $user) {
            // Each user makes 3 bookings
            for ($j = 0; $j < 3; $j++) {
                $package = $tripPackages[array_rand($tripPackages)];
                $participants = rand(1, 5);
                $status = $statuses[array_rand($statuses)];
                
                $booking = \App\Models\Booking::create([
                    'booking_code' => 'BKG' . strtoupper(uniqid()),
                    'user_id' => $user->id,
                    'trip_package_id' => $package->id,
                    'booking_date' => now()->subDays(rand(1, 30)),
                    'participants' => $participants,
                    'total_price' => $package->price * $participants,
                    'status' => $status,
                    'payment_status' => $status == 'pending' ? 'unpaid' : ($status == 'cancelled' ? 'refunded' : 'paid'),
                    'notes' => 'Tolong siapkan penjemputan di bandara.'
                ]);

                // 5. Create Reviews for completed bookings
                if ($status == 'completed') {
                    \App\Models\Review::create([
                        'user_id' => $user->id,
                        'trip_package_id' => $package->id,
                        'booking_id' => $booking->id,
                        'rating' => rand(4, 5),
                        'review_text' => 'Pengalaman yang sangat luar biasa dan tak terlupakan!'
                    ]);
                }
            }
        }
    }
}

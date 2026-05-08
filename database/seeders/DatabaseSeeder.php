<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'name' => 'Admin GlowBelle',
            'email' => 'admin@glowbelle.com',
            'password' => bcrypt('password123'),
        ]);

        // Create 10 customer users
        User::factory(10)->create([
            'password' => bcrypt('password123'),
        ]);

        // Create services
        Service::factory(12)->create();

        // Create staff members
        Staff::factory(5)->create();

        // Create bookings with details and payments
        $users = User::where('role', 'customer')->get();
        $services = Service::all();
        $staffs = Staff::all();

        foreach ($users as $user) {
            // Create 2-3 bookings per customer
            for ($i = 0; $i < rand(2, 3); $i++) {
                $booking = Booking::factory()->create([
                    'user_id' => $user->id,
                    'staff_id' => $staffs->random()->id,
                ]);

                // Add 1-2 services to each booking
                $randomServices = $services->random(rand(1, 2));
                foreach ($randomServices as $service) {
                    BookingDetail::factory()->create([
                        'booking_id' => $booking->id,
                        'service_id' => $service->id,
                        'price' => $service->price,
                    ]);
                }

                // Create payment for booking
                $totalPrice = $booking->bookingDetails()->sum('price');
                Payment::factory()->create([
                    'booking_id' => $booking->id,
                    'amount' => $totalPrice,
                ]);
            }
        }
    }
}


<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = [
            [
                'property_id' => 1,
                'user_id' => 5, // Jane Tenant
                'start_date' => Carbon::now()->addDays(30),
                'end_date' => Carbon::now()->addMonths(13),
                'total_amount' => 2500.00,
                'status' => 'pending',
                'message' => 'I am interested in renting this beautiful apartment. I work as a software engineer and can provide references.',
            ],
            [
                'property_id' => 3,
                'user_id' => 6, // Bob Renter
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addMonths(12)->addDays(15),
                'total_amount' => 3500.00,
                'status' => 'approved',
                'message' => 'Looking for a family home. We have two kids and would love this house.',
            ],
            [
                'property_id' => 7,
                'user_id' => 7, // Alice Johnson
                'start_date' => Carbon::now()->subMonths(3),
                'end_date' => Carbon::now()->addMonths(9),
                'total_amount' => 2500.00,
                'status' => 'active',
                'message' => 'Perfect location for my new job!',
            ],
            [
                'property_id' => 2,
                'user_id' => 8, // David Smith
                'start_date' => Carbon::now()->subMonths(1),
                'end_date' => Carbon::now()->addMonths(11),
                'total_amount' => 1200.00,
                'status' => 'active',
                'message' => 'Student looking for accommodation near campus.',
            ],
            [
                'property_id' => 4,
                'user_id' => 9, // Emma Wilson
                'start_date' => Carbon::now()->addDays(45),
                'end_date' => Carbon::now()->addMonths(13)->addDays(45),
                'total_amount' => 2800.00,
                'status' => 'pending',
                'message' => 'Relocating for work. Would love to rent this modern condo.',
            ],
            [
                'property_id' => 5,
                'user_id' => 5,
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => Carbon::now()->addMonths(6),
                'total_amount' => 3200.00,
                'status' => 'completed',
                'message' => 'Loved the historic charm of this townhouse.',
            ],
            [
                'property_id' => 1,
                'user_id' => 6,
                'start_date' => Carbon::now()->addDays(10),
                'end_date' => null,
                'total_amount' => 2500.00,
                'status' => 'rejected',
                'message' => 'Very interested in this property.',
                'rejection_reason' => 'Property has been reserved for another tenant.',
            ],
        ];

        foreach ($bookings as $booking) {
            Booking::create($booking);
        }
    }
}

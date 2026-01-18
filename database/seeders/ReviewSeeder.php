<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'property_id' => 7,
                'user_id' => 7, // Alice Johnson (active booking)
                'booking_id' => 3,
                'rating' => 4,
                'comment' => 'Great location and affordable price. The apartment is smaller than expected but overall satisfied.',
                'is_approved' => true,
            ],
            [
                'property_id' => 2,
                'user_id' => 8, // David Smith (active booking)
                'booking_id' => 4,
                'rating' => 5,
                'comment' => 'Perfect for students! Close to campus, well-maintained, and the landlord is very responsive.',
                'is_approved' => true,
            ],
            [
                'property_id' => 5,
                'user_id' => 5, // Jane Tenant (completed booking)
                'booking_id' => 6,
                'rating' => 5,
                'comment' => 'Absolutely loved this townhouse! The historic features are beautiful and the neighborhood is wonderful. Highly recommend!',
                'is_approved' => true,
            ],
            [
                'property_id' => 3,
                'user_id' => 6,
                'booking_id' => 2,
                'rating' => 5,
                'comment' => 'Perfect family home! Our kids love the garden and the neighborhood is very safe. Great schools nearby.',
                'is_approved' => true,
            ],
            [
                'property_id' => 1,
                'user_id' => 9,
                'booking_id' => null,
                'rating' => 4,
                'comment' => 'Beautiful property with amazing views. A bit pricey but worth it for the location.',
                'is_approved' => true,
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}

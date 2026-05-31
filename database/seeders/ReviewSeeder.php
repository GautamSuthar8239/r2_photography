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
                'reviewer_name' => 'Rajesh Suthar',
                'email' => 'rajesh@example.com',
                'rating' => 5,
                'service' => 'Wedding Photography',
                'text' => 'Exceptional work! R2 Photography made our wedding day truly memorable. The attention to detail and the candid moments they captured are priceless.',
                'location' => 'Sanchore',
                'is_approved' => true,
            ],
            [
                'reviewer_name' => 'Sunita Devi',
                'email' => 'sunita@example.com',
                'rating' => 5,
                'service' => 'Pre-Wedding Shoot',
                'text' => 'Amazing pre-wedding shoot experience. The team was very creative and made us feel comfortable throughout the session. The photos turned out beautiful!',
                'location' => 'Jalore',
                'is_approved' => true,
            ],
            [
                'reviewer_name' => 'Ravi Kumar',
                'email' => 'ravi@example.com',
                'rating' => 4,
                'service' => 'Portrait Photography',
                'text' => 'Great portrait session. Professional setup and very friendly team. Would definitely recommend for anyone looking for quality photography in Rajasthan.',
                'location' => 'Jodhpur',
                'is_approved' => true,
            ],
        ];

        foreach ($reviews as $data) {
            Review::create($data);
        }
    }
}

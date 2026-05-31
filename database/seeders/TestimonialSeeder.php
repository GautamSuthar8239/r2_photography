<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Priya & Rahul Sharma',
                'role' => 'Wedding Photography · Sanchore, Rajasthan',
                'rating' => 5,
                'text' => 'R2 Photography captured every emotion of our wedding day like a dream. Ranjeet and Jasu have a magical ability to find the perfect moment in every scene. Our wedding album is something we\'ll treasure forever.',
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Anjali & Vikram Patel',
                'role' => 'Pre-Wedding Shoot · Jaisalmer, Rajasthan',
                'rating' => 5,
                'text' => 'Our pre-wedding shoot in the sand dunes was absolutely breathtaking. They transformed our vision into stunning reality. The photos are beyond what we imagined — pure art. Highly recommended!',
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Neha Sharma',
                'role' => 'Corporate Event · Jodhpur',
                'rating' => 5,
                'text' => 'We hired R2 for our corporate event and were blown away. Professional, punctual, and incredibly talented. The candid shots captured the energy of the evening perfectly. Will definitely work with them again.',
                'sort_order' => 3,
            ],
            [
                'client_name' => 'Meera & Arjun Singh',
                'role' => 'Wedding Photography · Jalore, Rajasthan',
                'rating' => 5,
                'text' => 'From the engagement to the reception, R2 Photography was with us every step of the way. The team made us feel so comfortable, and the results are absolutely stunning. Every photo tells a story.',
                'sort_order' => 4,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::create($data);
        }
    }
}

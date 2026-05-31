<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Grand Wedding Ceremony', 'category' => 'wedding', 'description' => 'Grand Hindu wedding ceremony photography in Rajasthan', 'image_path' => '/images/DSC_1713.jpg.jpeg', 'sort_order' => 1],
            ['title' => 'Golden Hour Portrait', 'category' => 'portrait', 'description' => 'Golden hour outdoor portrait photography session in Rajasthan', 'image_path' => '/images/DSC_9460.jpg.jpeg', 'sort_order' => 2],
            ['title' => 'Desert Romance', 'category' => 'prewedding', 'description' => 'Romantic desert pre-wedding shoot couple photography in Rajasthan sand dunes', 'image_path' => '/images/DSC_9325.jpg.jpeg', 'sort_order' => 3],
            ['title' => 'Corporate Event', 'category' => 'event', 'description' => 'Professional corporate event photography coverage in Rajasthan', 'image_path' => '/images/DSC_9431.jpg.jpeg', 'sort_order' => 4],
            ['title' => 'Bridal Radiance', 'category' => 'wedding', 'description' => 'Beautiful bride portrait wedding photography in Sanchore Rajasthan', 'image_path' => '/images/DSC_0753.jpg.jpeg', 'sort_order' => 5],
            ['title' => 'Fashion Editorial', 'category' => 'portrait', 'description' => 'Fashion editorial modelling portrait photography in Rajasthan', 'image_path' => '/images/DSC_0759.jpg.jpeg', 'sort_order' => 6],
            ['title' => 'Wedding Reception', 'category' => 'wedding', 'description' => 'Wedding reception candid photography with family and guests', 'image_path' => '/images/DSC_1515.jpg.jpeg', 'sort_order' => 7],
            ['title' => 'Rajasthan Heritage', 'category' => 'prewedding', 'description' => 'Pre-wedding shoot at Rajasthan heritage location', 'image_path' => '/images/DSC_1625.jpg.jpeg', 'sort_order' => 8],
            ['title' => 'Family Portrait', 'category' => 'portrait', 'description' => 'Family portrait photography session in Sanchore Rajasthan', 'image_path' => '/images/DSC_3766.jpg.jpeg', 'sort_order' => 9],
            ['title' => 'Bridal Glow', 'category' => 'wedding', 'description' => 'Bridal portrait photography', 'image_path' => '/images/bride1.jpg', 'sort_order' => 10],
            ['title' => 'Bridal Elegance', 'category' => 'wedding', 'description' => 'Beautiful bridal photography', 'image_path' => '/images/bride2.jpg', 'sort_order' => 11],
            ['title' => 'Together Forever', 'category' => 'prewedding', 'description' => 'Couple pre-wedding shoot', 'image_path' => '/images/couple1.jpg', 'sort_order' => 12],
            ['title' => 'Wedding Couple', 'category' => 'wedding', 'description' => 'Wedding couple portrait', 'image_path' => '/images/couple2.jpg', 'sort_order' => 13],
            ['title' => 'Groom Portrait', 'category' => 'portrait', 'description' => 'Groom portrait photography', 'image_path' => '/images/groom1_11zon.webp', 'sort_order' => 14],
            ['title' => 'Groom Prep', 'category' => 'wedding', 'description' => 'Groom preparation', 'image_path' => '/images/groom2.jpg', 'sort_order' => 15],
            ['title' => 'Groom Style', 'category' => 'portrait', 'description' => 'Groom style portrait', 'image_path' => '/images/groom3.jpg', 'sort_order' => 16],
            ['title' => 'Groom Ready', 'category' => 'wedding', 'description' => 'Groom getting ready', 'image_path' => '/images/groom4.jpg', 'sort_order' => 17],
            ['title' => 'Wedding Details', 'category' => 'wedding', 'description' => 'Wedding details photo', 'image_path' => '/images/IMG_20260225_031341.jpg.jpeg', 'sort_order' => 18],
            ['title' => 'Wedding Rituals', 'category' => 'wedding', 'description' => 'Traditional wedding rituals', 'image_path' => '/images/SAN_1518.JPG.jpeg', 'sort_order' => 19],
            ['title' => 'Joyful Moments', 'category' => 'wedding', 'description' => 'Joyful wedding celebration', 'image_path' => '/images/SAN_1520.JPG.jpeg', 'sort_order' => 20],
            ['title' => 'Traditional Wedding', 'category' => 'wedding', 'description' => 'Traditional Indian wedding ceremony', 'image_path' => '/images/SAN_1540.JPG.jpeg', 'sort_order' => 21],
            ['title' => 'Event Celebration', 'category' => 'event', 'description' => 'Special event celebration coverage', 'image_path' => '/images/SAN_1551.JPG.jpeg', 'sort_order' => 22],
            ['title' => 'Festive Vibes', 'category' => 'event', 'description' => 'Festive event celebration', 'image_path' => '/images/SAN_1566.JPG.jpeg', 'sort_order' => 23],
            ['title' => 'Special Occasion', 'category' => 'event', 'description' => 'Special occasion photography', 'image_path' => '/images/SAN_1594.JPG.jpeg', 'sort_order' => 24],
        ];

        foreach ($items as $item) {
            Portfolio::create($item);
        }
    }
}

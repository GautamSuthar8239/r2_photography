<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Site
            ['key' => 'site_name', 'value' => 'R2 Photography', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'हर क्लिक में बस एक बात — आपके सपनों की कहानी।', 'type' => 'text'],
            ['key' => 'site_subtitle', 'value' => 'Two Eyes. One Vision.', 'type' => 'text'],
            ['key' => 'site_url', 'value' => 'https://r2photography.in', 'type' => 'url'],
            ['key' => 'site_description', 'value' => 'Professional wedding photography, pre-wedding shoots, and portrait sessions in Sanchore, Jalore, Rajasthan. Capturing your love story with honesty and perfection.', 'type' => 'textarea'],

            // Contact
            ['key' => 'owner_name', 'value' => 'Ranjeet Paldiya', 'type' => 'text'],
            ['key' => 'owner_email', 'value' => 'info@r2photography.in', 'type' => 'email'],
            ['key' => 'owner_phone', 'value' => '+91 98285 00839', 'type' => 'text'],
            ['key' => 'owner_whatsapp', 'value' => '919828500839', 'type' => 'text'],

            // Address
            ['key' => 'address_street', 'value' => 'Sanchore', 'type' => 'text'],
            ['key' => 'address_city', 'value' => 'Sanchore', 'type' => 'text'],
            ['key' => 'address_region', 'value' => 'Rajasthan', 'type' => 'text'],
            ['key' => 'address_postal_code', 'value' => '343041', 'type' => 'text'],
            ['key' => 'address_country', 'value' => 'IN', 'type' => 'text'],
            ['key' => 'latitude', 'value' => '24.7586', 'type' => 'text'],
            ['key' => 'longitude', 'value' => '71.7834', 'type' => 'text'],

            // Social
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/r2_photography.in', 'type' => 'url'],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com/@r2photography07', 'type' => 'url'],
            ['key' => 'twitter_url', 'value' => 'https://x.com/photography_r2', 'type' => 'url'],

            // Stats
            ['key' => 'stat_projects', 'value' => '150+', 'type' => 'text'],
            ['key' => 'stat_projects_label', 'value' => 'Photography Projects', 'type' => 'text'],
            ['key' => 'stat_clients', 'value' => '300+', 'type' => 'text'],
            ['key' => 'stat_clients_label', 'value' => 'Happy Couples & Clients', 'type' => 'text'],
            ['key' => 'stat_years', 'value' => '5+', 'type' => 'text'],
            ['key' => 'stat_years_label', 'value' => 'Years in Photography', 'type' => 'text'],
            ['key' => 'stat_films', 'value' => '200+', 'type' => 'text'],
            ['key' => 'stat_films_label', 'value' => 'Wedding Films Created', 'type' => 'text'],

            // SEO
            ['key' => 'schema_rating_value', 'value' => '5.0', 'type' => 'text'],
            ['key' => 'schema_review_count', 'value' => '47', 'type' => 'text'],
            ['key' => 'og_image', 'value' => '/logo/og-image.png', 'type' => 'image'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Website;
use App\Services\WebsiteGeneratorService;
use Illuminate\Database\Seeder;

class DemoBusinessesSeeder extends Seeder
{
    public function run(): void
    {
        $generator = app(WebsiteGeneratorService::class);

        $bakery = Business::firstOrCreate(
            ['name' => 'Bombay Bakehouse & Cafe', 'city' => 'Mumbai'],
            [
                'category' => 'Artisan Bakery & Cafe',
                'description' => 'Neighborhood sourdough bakery and specialty coffee bar serving freshly baked breads, pastries, and celebration cakes daily.',
                'phone' => '+91 22 2640 0199',
                'email' => 'hello@bombaybakehouse.example',
                'address' => '14 Pali Hill Road, Bandra West, Mumbai 400050',
                'instagram_url' => 'https://instagram.com/bombaybakehouse.example',
                'google_business_url' => 'https://maps.google.com/?q=Bandra+West+Mumbai',
                'owner_notes' => "Sourdough Country Loaf - Rs 280\nButter Croissant - Rs 140\nCold Brew Coffee - Rs 210\nOpen Tue-Sun: 8:00 AM to 9:00 PM",
                'research_status' => 'local_only',
            ]
        );

        if (! $bakery->websites()->exists()) {
            $site = $generator->generateWebsite($bakery);
            $site->update([
                'status' => Website::STATUS_PUBLISHED,
                'published_at' => now(),
            ]);
        }

        $clinic = Business::firstOrCreate(
            ['name' => 'Sahyadri Physiotherapy & Rehab', 'city' => 'Pune'],
            [
                'category' => 'Physiotherapy Clinic',
                'description' => 'Evidence-based orthopedic rehabilitation, sports injury recovery, and posture therapy led by licensed physiotherapists.',
                'phone' => '+91 20 2565 0144',
                'email' => 'care@sahyadriphysio.example',
                'address' => '2nd Floor, Fergusson College Road, Shivajinagar, Pune 411004',
                'website_url' => 'https://sahyadriphysio.example',
                'owner_notes' => "Initial Physiotherapy Assessment - Rs 700\nSports Injury Rehab Session - Rs 900\nPosture & Ergonomic Consultation - Rs 800",
                'research_status' => 'local_only',
            ]
        );

        if (! $clinic->websites()->exists()) {
            $generator->generateWebsite($clinic);
        }
    }
}
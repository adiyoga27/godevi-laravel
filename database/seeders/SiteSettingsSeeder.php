<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'GODEVI', 'group' => 'general', 'label' => 'Site Name'],
            ['key' => 'site_tagline', 'value' => 'Discover Authentic Bali Villages', 'group' => 'general', 'label' => 'Tagline'],
            ['key' => 'site_email', 'value' => 'hello@godevi.com', 'group' => 'general', 'label' => 'Contact Email'],
            ['key' => 'site_phone', 'value' => '+6281234567890', 'group' => 'general', 'label' => 'Phone'],
            ['key' => 'site_address', 'value' => 'Bali, Indonesia', 'group' => 'general', 'label' => 'Address'],
            ['key' => 'meta_description', 'value' => 'GODEVI helps you discover authentic Bali village experiences, cultural events, and traditional homestays.', 'group' => 'seo', 'label' => 'Default Meta Description'],
            ['key' => 'google_analytics', 'value' => null, 'group' => 'seo', 'label' => 'Google Analytics ID'],
            ['key' => 'google_search_console', 'value' => null, 'group' => 'seo', 'label' => 'GSC Verification'],
            ['key' => 'currency', 'value' => 'IDR', 'group' => 'payment', 'label' => 'Currency'],
            ['key' => 'midtrans_env', 'value' => 'sandbox', 'group' => 'payment', 'label' => 'Midtrans Environment'],
            ['key' => 'facebook_url', 'value' => null, 'group' => 'social', 'label' => 'Facebook URL'],
            ['key' => 'instagram_url', 'value' => null, 'group' => 'social', 'label' => 'Instagram URL'],
            ['key' => 'youtube_url', 'value' => null, 'group' => 'social', 'label' => 'YouTube URL'],
        ];

        foreach ($settings as $s) {
            SiteSetting::create($s);
        }
    }
}

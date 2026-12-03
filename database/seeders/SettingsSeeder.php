<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Branding
            ['key' => 'site_name', 'value' => "Dental Care 'N' Cure", 'group' => 'branding', 'label' => 'Site Name', 'type' => 'text'],
            ['key' => 'tagline', 'value' => 'We take care of your smiles', 'group' => 'branding', 'label' => 'Top Bar Tagline', 'type' => 'text'],
            ['key' => 'logo', 'value' => 'images/logo.png', 'group' => 'branding', 'label' => 'Website Logo', 'type' => 'image'],
            ['key' => 'logo_banner', 'value' => 'images/logo-banner.png', 'group' => 'branding', 'label' => 'Default OG / Banner Logo', 'type' => 'image'],
            ['key' => 'favicon', 'value' => 'images/favicon.ico', 'group' => 'branding', 'label' => 'Favicon', 'type' => 'image'],

            // Contact & Clinic
            ['key' => 'phone', 'value' => '+91- 9310999214', 'group' => 'contact', 'label' => 'Primary Phone (Display)', 'type' => 'text'],
            ['key' => 'phone_tel', 'value' => '+919310999214', 'group' => 'contact', 'label' => 'Primary Phone (tel: link)', 'type' => 'text'],
            ['key' => 'landline', 'value' => '011-47082337', 'group' => 'contact', 'label' => 'Landline (Display)', 'type' => 'text'],
            ['key' => 'landline_tel', 'value' => '+911147082337', 'group' => 'contact', 'label' => 'Landline (tel: link)', 'type' => 'text'],
            ['key' => 'email', 'value' => 'info@dentalcarencure.com', 'group' => 'contact', 'label' => 'Primary Email', 'type' => 'email'],
            ['key' => 'secondary_email', 'value' => 'drmansiarora@gmail.com', 'group' => 'contact', 'label' => 'Doctor / Secondary Email', 'type' => 'email'],
            ['key' => 'address_short', 'value' => '1st Floor, D2, Shubham Enclave, Paschim Vihar, New Delhi', 'group' => 'contact', 'label' => 'Header Short Address', 'type' => 'text'],
            ['key' => 'address_line1', 'value' => '1st Floor, D2, Shubham Enclave,', 'group' => 'contact', 'label' => 'Footer Address Line 1', 'type' => 'text'],
            ['key' => 'address_line2', 'value' => 'Paschim Vihar, New Delhi - 110063', 'group' => 'contact', 'label' => 'Footer Address Line 2', 'type' => 'text'],
            ['key' => 'clinic_hours', 'value' => 'Monday - Saturday <span>10.00 am - 8.00pm</span>', 'group' => 'contact', 'label' => 'Clinic Open Hours (HTML)', 'type' => 'text'],
            ['key' => 'clinic_closed_day', 'value' => 'Sunday <span>Closed</span>', 'group' => 'contact', 'label' => 'Clinic Closed Day (HTML)', 'type' => 'text'],
            ['key' => 'footer_about', 'value' => 'The clinic is headed by Dr Mansi Arora Punia, who is a prosthodontist and implantologist with more than 20+ years of clinical experience.', 'group' => 'contact', 'label' => 'Footer About Summary', 'type' => 'textarea'],
            ['key' => 'copyright_text', 'value' => 'Dental Care & Cure. All Rights Reserved.', 'group' => 'contact', 'label' => 'Footer Copyright Text', 'type' => 'text'],

            // Social Links
            ['key' => 'facebook_url', 'value' => 'https://www.facebook.com/DentalCarenCure/', 'group' => 'social', 'label' => 'Facebook URL', 'type' => 'url'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com/DentalCareNCure', 'group' => 'social', 'label' => 'Twitter / X URL', 'type' => 'url'],
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/dentalcarencure/', 'group' => 'social', 'label' => 'Instagram URL', 'type' => 'url'],
            ['key' => 'youtube_url', 'value' => 'https://www.youtube.com/channel/UCIlqkg_bkS8_949GqFP74Xw', 'group' => 'social', 'label' => 'YouTube URL', 'type' => 'url'],

            // SEO & Analytics
            ['key' => 'default_meta_title', 'value' => "Best Dental Clinic in Paschim Vihar, Delhi - Dental Care 'N' Cure", 'group' => 'seo', 'label' => 'Default Meta Title', 'type' => 'text'],
            ['key' => 'default_meta_description', 'value' => 'Looking for the best dentist in Delhi? Our dental clinic offers expert dental care with advanced technology and personalized treatments. Book your appointment today!', 'group' => 'seo', 'label' => 'Default Meta Description', 'type' => 'textarea'],
            ['key' => 'default_og_title', 'value' => "Best Dentist in Delhi | Dental Clinic in West Delhi - Dental Care 'N' Cure", 'group' => 'seo', 'label' => 'Default OG Title', 'type' => 'text'],
            ['key' => 'google_site_verification', 'value' => 'FKlZnBEjqjoOBpKOemSSoHBbj1FAZRQh4SpGq6a2xmE', 'group' => 'seo', 'label' => 'Google Site Verification Code', 'type' => 'text'],
            ['key' => 'ga_measurement_id', 'value' => 'G-4G2C4ZHX8E', 'group' => 'seo', 'label' => 'Google Analytics Measurement ID', 'type' => 'text'],
            ['key' => 'gtm_id', 'value' => 'GTM-WXFMHMFJ', 'group' => 'seo', 'label' => 'Google Tag Manager ID', 'type' => 'text'],
            ['key' => 'practo_widget_id', 'value' => 'e0b38d457e7af9c3', 'group' => 'seo', 'label' => 'Practo Widget ID', 'type' => 'text'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        Setting::clearCache();
    }
}

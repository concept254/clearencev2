<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // group, key, value, type, label
            ['general', 'site_name', 'Clearance Central', 'text', 'Site name'],
            ['general', 'tagline', 'We Get The Job Done Right', 'text', 'Tagline'],
            ['general', 'footer_about', 'Over the years we have established a reputation in successfully providing document services that meet the needs of all our clients, consistently providing satisfactory results - and thrive in ensuring optimum convenience.', 'textarea', 'Footer about text'],
            ['general', 'copyright', 'Copyright ©2026 All rights reserved | Clearance Central', 'text', 'Copyright line'],

            // Contact details - the tel: link is generated from the displayed number, so they can never disagree again.
            ['contact', 'email', 'info@clearancecentral.co.za', 'email', 'Public email'],
            ['contact', 'enquiry_notify_email', 'info@clearancecentral.co.za', 'email', 'New application notifications go to'],
            ['contact', 'phone_primary', '+27 63 179 2418', 'phone', 'Primary phone'],
            ['contact', 'phone_secondary', '+27 72 083 9162', 'phone', 'Secondary phone'],
            ['contact', 'whatsapp_number', '+27 63 179 2418', 'phone', 'WhatsApp number (confirm with client)'],
            ['contact', 'topbar_text', 'Phone no: {phone_primary} or email us: {email}', 'text', 'Top bar text'],

            ['home', 'home_hero_title', 'Police Clearance Certificates', 'text', 'Home hero heading'],
            ['home', 'home_hero_text', 'We Get The Job Done Right.', 'textarea', 'Home hero text'],
            ['home', 'home_cta_title', 'Ready to get started?', 'text', 'Home bottom call-to-action heading'],
            ['general', 'logo', '', 'image', 'Logo (leave empty to use the default)'],

            ['social', 'facebook', '', 'url', 'Facebook URL'],
            ['social', 'twitter', '', 'url', 'Twitter / X URL'],
            ['social', 'instagram', '', 'url', 'Instagram URL'],
            ['social', 'linkedin', '', 'url', 'LinkedIn URL'],
            ['social', 'youtube', '', 'url', 'YouTube URL'],

            ['seo', 'default_title_suffix', ' | Clearance Central', 'text', 'Title suffix'],
            ['seo', 'home_title', 'Police Clearance Certificates | South African & Zimbabwean Police Clearance Certificates - We Get The Job Done Right', 'text', 'Home page title'],
            ['seo', 'home_description', '', 'textarea', 'Home page meta description (copy from current site)'],
            ['seo', 'gtm_id', 'GTM-MQKKQQL', 'text', 'Google Tag Manager ID'],
        ];

        foreach ($rows as [$group, $key, $value, $type, $label]) {
            Setting::put($key, $value, $group, $type, $label);
        }
    }
}

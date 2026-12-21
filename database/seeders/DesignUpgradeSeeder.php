<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slide;
use Database\Seeders\Concerns\ReadsSeedData;
use Illuminate\Database\Seeder;

/**
 * Safe to run on an existing install:  php artisan db:seed --class=DesignUpgradeSeeder
 * It adds the new content fields (home slider, page banners, map data, settings) without touching users or applications.
 */
class DesignUpgradeSeeder extends Seeder
{
    use ReadsSeedData;

    private string $u = 'https://clearancecentral.co.za/wp-content/uploads/';

    public function run(): void
    {
        $this->settings();
        $this->slides();
        $this->pages();
        $this->services();
        $this->branches();
        $this->menus();
    }

    private function setIfEmpty(string $key, string $value, string $group, string $type, string $label): void
    {
        $existing = Setting::where('key', $key)->first();
        if (! $existing) {
            Setting::put($key, $value, $group, $type, $label);
        } elseif ($existing->value === null || $existing->value === '') {
            $existing->update(['value' => $value]);
            \Illuminate\Support\Facades\Cache::forget('settings.all');
        }
    }

    private function settings(): void
    {
        $rows = [
            ['social', 'facebook', 'https://www.facebook.com/ClearanceCentral', 'url', 'Facebook URL'],
            ['social', 'twitter', 'https://twitter.com/ClearanceCentr1', 'url', 'Twitter / X URL'],
            ['social', 'instagram', 'https://www.instagram.com/clearancecentral_sa/', 'url', 'Instagram URL'],
            ['social', 'linkedin', 'https://www.linkedin.com/company/clearance-central', 'url', 'LinkedIn URL'],
            ['social', 'youtube', 'https://www.youtube.com/channel/UCsdXLXVOHkqpccDysSjjP2Q', 'url', 'YouTube URL'],
            ['seo', 'home_description', 'We Get The Job Done Right', 'textarea', 'Home page meta description'],

            ['home', 'home_finder_title', 'Find your police clearance', 'text', 'Search card heading'],
            ['home', 'home_finder_text', 'Choose your country or search for any document service.', 'text', 'Search card text'],
            ['home', 'home_about_eyebrow', 'Welcome to Clearance Central', 'text', 'About section: small heading'],
            ['home', 'home_about_title', 'We Get The Job Done Right', 'text', 'About section: heading'],
            ['home', 'home_about_body', '<p>At Clearance Central, we’re 100% committed to being your trusted go-to document services experts, providing convenience in processing the below services on your behalf:</p>'
                . '<ul><li>South African, Zimbabwean, Kenyan, Namibian, Zambian, Malawian, Botswana and Tanzanian Police Clearance Certificates (PCC)</li>'
                . '<li>Document Apostille on required paperwork, through government institutions such as the Department of International Relations and Cooperation (DIRCO)</li>'
                . '<li>Translation of documents into Spanish, Portuguese, Czech, French and Italian – conducted by qualified professionals accredited by the South African Translators’ Institute</li>'
                . '<li>Zimbabwean Birth Certificates, Marriage Certificates and Letter of No Impediment</li>'
                . '<li>South African Letter of No Impediment</li>'
                . '<li>Background Screening through electronic fingerprint checks that are verified against the SAPS Criminal Record Centre database</li>'
                . '<li>South African Council for Educators (SACE) Clearance Certificate, required by education professionals before they can start teaching</li></ul>'
                . '<p>All our service offerings are aimed at providing clients with maximum value for money and convenience, catering to all your document service needs on your behalf – no matter where you are situated in the world.</p>'
                . '<p>Our offices are located in Johannesburg and Harare, and we also have credible Clearance Central agents who form part of our remote network of representatives across the African continent.</p>'
                . '<p>Get in touch and let us assist with all your document needs – swiftly and securely.</p>', 'html', 'About section: body'],
            ['home', 'home_about_notice', 'Clearance Central is NOT by any definition or means, a government organisation, an entity appointed by the government or affiliated with any government department. We are an independently registered company.', 'textarea', 'About section: disclaimer'],
            ['home', 'home_about_image', $this->u . '2020/03/about.jpg', 'text', 'About section: image URL'],
            ['home', 'home_cta_eyebrow', 'Free consultation', 'text', 'Call-to-action band: small heading'],
            ['home', 'home_cta_title', 'Experience the CONVENIENCE you seek through our TRUSTED SERVICES', 'text', 'Call-to-action band: heading'],
            ['home', 'home_cta_text', 'Our core values at Clearance Central aim to eliminate the stress usually associated with applying for national documents, as we conduct these processes on your behalf using secure methods that guarantee swift turnaround times in couriering your documents back.', 'textarea', 'Call-to-action band: text'],
            ['home', 'home_cta_label', 'Free Consultation', 'text', 'Call-to-action band: button label'],
            ['home', 'home_cta_url', '/contact-us/', 'text', 'Call-to-action band: button link'],
            ['home', 'home_cta_image', $this->u . '2020/03/shutterstock_1500757631-1.jpg', 'text', 'Call-to-action band: background image URL'],
            ['home', 'page_cta_eyebrow', 'Money back guarantee', 'text', 'Page call-to-action banner: small heading'],
            ['home', 'page_cta_title', 'Our services come with a complete MONEY BACK GUARANTEE', 'text', 'Page call-to-action banner: heading'],
            ['home', 'page_cta_text', 'At Clearance Central, we’re 100% committed to being your trusted go-to agent that will make sure we cater to your every need when it comes to the successful processing of your South African and Zimbabwean Police Clearance Certificates (PCC).', 'textarea', 'Page call-to-action banner: text'],
            ['home', 'page_cta_label', 'Apply now', 'text', 'Page call-to-action banner: button label'],
            ['home', 'page_cta_url', '/apply', 'text', 'Page call-to-action banner: button link'],
            ['home', 'testimonials_eyebrow', 'Testimonies', 'text', 'Testimonials: small heading'],
            ['home', 'testimonials_title', 'Happy Clients & Feedbacks', 'text', 'Testimonials: heading'],
            ['home', 'home_video_url', 'https://www.youtube.com/watch?v=ilLAc_IMo2E', 'url', 'Testimonials video (YouTube link)'],
            ['home', 'home_video_title', 'Clearance Central Testimonials', 'text', 'Testimonials video title'],
            ['home', 'newsletter_title', 'Stay in the loop', 'text', 'Newsletter: heading'],
            ['home', 'newsletter_text', 'Get updates on document requirements, turnaround times and new services. No spam, unsubscribe any time.', 'textarea', 'Newsletter: text'],
        ];
        foreach ($rows as [$group, $key, $value, $type, $label]) {
            $this->setIfEmpty($key, $value, $group, $type, $label);
        }
        Setting::where('key', 'home_about_body')->update(['type' => 'html']);
    }

    private function slides(): void
    {
        $rows = [
            ['Stop Searching. Let Us Help You.', 'We Specialize in Police Clearances.', 'South African, Zimbabwean, Kenyan, Namibian, Zambian, Malawian, Botswana and Tanzanian Police Clearance Certificates, processed on your behalf wherever you are in the world.', '2020/03/Slide2.webp'],
            ['Clearance Central', 'Money back guarantee', 'Our services come with a complete money back guarantee, should we fail to deliver within the stipulated timelines.', '2020/03/Slide4.webp'],
            ['Clearance Central', 'Police Clearance Certificates.', 'Avoid the drama of standing in queues and dealing with government officials. Let us handle this for you.', '2020/03/Slide3.webp'],
            ['Clearance Central', 'Committed to helping you.', 'Our core values aim to eliminate the stress usually associated with applying for national documents, using secure methods that guarantee swift turnaround times.', '2020/03/Slide1-op.webp'],
            ['Clearance Central', 'We Get The Job Done Right.', 'With offices located in Johannesburg and Harare, our dedicated team of industry professionals is waiting to assist you, wherever you are.', '2020/03/Slide5.webp'],
        ];
        Slide::query()->delete();
        foreach ($rows as $i => [$sub, $title, $intro, $img]) {
            Slide::create([
                'subtitle' => $sub, 'title' => $title, 'intro' => $intro, 'legacy_image_url' => $this->u . $img,
                'button_label' => 'Start your application', 'button_url' => '/apply',
                'button2_label' => $i === 4 ? 'Contact us' : 'Learn more', 'button2_url' => $i === 4 ? '/contact-us/' : '/how-it-works/',
                'is_active' => true, 'sort_order' => $i,
            ]);
        }
    }

    private function pages(): void
    {
        $meta = $this->load('pages_meta');
        $extras = [
            'about-us' => ['team', 'cta', 'testimonials'],
            'about-us/meet-the-team' => ['cta'],
            'how-it-works' => ['faqs', 'cta'],
            'testimonials' => ['cta'],
            'faqs' => ['cta'],
            'downloads' => ['cta'],
            'background-screening' => ['faqs', 'cta'],
            'fingerprints-for-sace' => ['faqs', 'cta'],
            'clearance-central-document-translation-services' => ['faqs', 'cta'],
            'zimbabwe-documents-legalisation' => ['faqs', 'cta'],
        ];

        foreach (Page::all() as $page) {
            $slug = basename($page->path);
            $m = $meta[$slug] ?? null;
            $update = [];
            if ($m) {
                $update['tagline'] = $page->tagline ?: ($m['tagline'] ?: null);
                $update['legacy_hero_url'] = $page->legacy_hero_url ?: ($m['header'] ?: null);
                $update['legacy_side_url'] = $page->legacy_side_url ?: ($m['thumb'] ?: null);
            }
            if ($page->extras === null) {
                $update['extras'] = $extras[$page->path] ?? [];
            }
            if ($page->path === 'how-it-works' && ! $page->video_url) {
                $update['video_url'] = 'https://www.youtube.com/watch?v=cXfDK0JpV2s';
                $update['video_title'] = 'How The Clearance Central Submission Process Works';
            }
            // The side image only makes sense on the long-form pages.
            if (! in_array($page->path, ['about-us', 'how-it-works', 'background-screening', 'fingerprints-for-sace', 'testimonials'], true)) {
                $update['legacy_side_url'] = $page->side_image ? $page->legacy_side_url : null;
            }
            if ($update) {
                $page->update($update);
            }
        }
        Page::where('path', 'home')->update(['tagline' => null]);
    }

    private function services(): void
    {
        $cards = [
            'south-africa' => 'Are you in need of a South African Police Clearance Certificate? Clearance Central is at your service. Avoid the drama of standing in queues and dealing with government officials. Let us handle this for you.',
            'zimbabwe' => 'If you’re a citizen of Zimbabwe who currently lives abroad and you require a Zimbabwean Police Clearance Certificate, we are here to assist with your application without the added stress of dealing with government departments. 72 hours is all it takes to complete the process or your money back guaranteed.',
        ];
        foreach ($cards as $slug => $text) {
            Service::where('slug', $slug)->update(['card_text' => $text, 'is_featured' => true]);
        }
    }

    private function branches(): void
    {
        // The WordPress coordinates for Johannesburg pointed at the Karoo, so use the street address instead.
        Branch::where('slug', 'johannesburg-south-africa')->update([
            'map_query' => '128 Lesley Avenue, Design Quarter, Fourways, 2191, South Africa',
            'latitude' => null, 'longitude' => null,
        ]);
        Branch::where('slug', 'harare-zimbabwe-2')->update(['map_query' => '3194 Old Highfields, Harare, Zimbabwe']);
    }

    private function menus(): void
    {
        MenuItem::where('menu', 'footer_legal')->where('label', 'Terms')->update(['url' => '/terms-conditions/']);
    }
}

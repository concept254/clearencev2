<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Redirect;
use Illuminate\Database\Seeder;

class MenuAndRedirectSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'header' => [
                ['Home', '/'], ['About us', '/about-us/'], ['Services', '/services/'], ['How it works', '/how-it-works/'],
                ['FAQ’s', '/faqs/'], ['Testimonials', '/testimonials/'], ['Downloads', '/downloads/'], ['Contact us', '/contact-us/'],
            ],
            'footer_pcc' => [
                ['South Africa', '/product/south-africa/'], ['Zimbabwe', '/product/zimbabwe/'],
                ['Kenya', '/product/kenya-police-clearence/'], ['Namibia', '/product/namibia-police-clearence/'],
                ['Zambia', '/product/zambian-police-clearance/'], ['Tanzania', '/product/tanzania-police-clearance-application/'],
                ['Malawi', '/product/malawi-police-clearance-application/'], ['Botswana', '/product/botswana-police-clearance-application/'],
            ],
            'footer_about' => [
                ['About us', '/about-us/'], ['Team', '/about-us/meet-the-team/'], ['Contact us', '/contact-us/'],
                ['Payments', '/payments/'], ['Downloads', '/downloads/'], ['Terms & conditions', '/terms-conditions/'],
            ],
            'footer_sa' => [
                ['Apostille', '/product/document-apostille-services/'],
                ['Translations', '/clearance-central-document-translation-services/'],
                ['Screening', '/background-screening/'], ['SACE', '/fingerprints-for-sace/'],
            ],
            'footer_legal' => [['Terms', '/terms/'], ['Privacy', '/privacy/']],
        ];

        foreach ($menus as $menu => $items) {
            foreach ($items as $i => [$label, $url]) {
                MenuItem::updateOrCreate(['menu' => $menu, 'url' => $url, 'label' => $label], ['sort_order' => $i]);
            }
        }

        // The live footer also links "Careers" and "Compliances", but no matching pages exist in the export.
        // Added inactive so the client can supply pages and switch them on.
        MenuItem::updateOrCreate(['menu' => 'footer_about', 'label' => 'Careers'], ['url' => '/careers/', 'is_active' => false, 'sort_order' => 90]);
        MenuItem::updateOrCreate(['menu' => 'footer_legal', 'label' => 'Compliances'], ['url' => '/compliances/', 'is_active' => false, 'sort_order' => 90]);

        // Old WooCommerce pages that no longer exist. Review the targets before launch.
        $redirects = [
            '/cart' => '/services/', '/checkout' => '/services/', '/my-account' => '/portal',
            '/shop' => '/services/', '/payments-old' => '/payments/', '/home2' => '/', '/site-map' => '/sitemap.xml',
            // old AIOSEO child sitemaps -> the single new sitemap
            '/addl-sitemap.xml' => '/sitemap.xml', '/post-sitemap.xml' => '/sitemap.xml', '/page-sitemap.xml' => '/sitemap.xml',
            '/product-sitemap.xml' => '/sitemap.xml', '/slide-sitemap.xml' => '/sitemap.xml', '/sitemap_index.xml' => '/sitemap.xml',
        ];
        foreach ($redirects as $from => $to) {
            Redirect::updateOrCreate(['from_path' => $from], ['to_path' => $to, 'status_code' => 301]);
        }
    }
}

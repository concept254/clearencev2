<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Service;
use App\Models\ServiceType;
use Database\Seeders\Concerns\ReadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogueSeeder extends Seeder
{
    use ReadsSeedData;

    /** name, iso2, regex matched against the product title (first match wins) */
    private array $countries = [
        ['South Sudan', 'SS', '/south sudan/i'],
        ['Zimbabwe', 'ZW', '/zimbabw|\bzim\b/i'],
        ['Zambia', 'ZM', '/zambia/i'],
        ['Uganda', 'UG', '/ugand/i'],
        ['Ethiopia', 'ET', '/ethiop/i'],
        ['Tanzania', 'TZ', '/tanzania/i'],
        ['Malawi', 'MW', '/malawi/i'],
        ['Botswana', 'BW', '/botswana/i'],
        ['Kenya', 'KE', '/kenya/i'],
        ['Namibia', 'NA', '/namibia/i'],
        ['Mozambique', 'MZ', '/mozambique/i'],
        ['Swaziland', 'SZ', '/swaziland|eswatini/i'],
        ['Angola', 'AO', '/angola/i'],
        ['Cameroon', 'CM', '/cameroon/i'],
        ['DRC', 'CD', '/\bdrc\b|congo/i'],
        ['Nigeria', 'NG', '/nigeria/i'],
        ['Somalia', 'SO', '/somalia/i'],
        ['Egypt', 'EG', '/egypt/i'],
        ['Vietnam', 'VN', '/vietnam/i'],
        ['Ghana', 'GH', '/ghana/i'],
        ['Mauritius', 'MU', '/mauritius/i'],
        ['Sierra Leone', 'SL', '/sierra leone/i'],
        ['South Africa', 'ZA', '/^sa\b|south africa/i'],
    ];

    /** slug, name, lucide icon, regex (first match wins) */
    private array $types = [
        ['vehicle-services', 'Vehicle Services', 'car', '/vehicle/i'],
        ['police-clearance', 'Police Clearance Certificates', 'shield-check', '/police clear[ae]n[cs]e/i'],
        ['birth-certificates', 'Birth Certificates', 'baby', '/birth cert/i'],
        ['marriage-certificates', 'Marriage Certificates', 'heart-handshake', '/marriage cert/i'],
        ['death-certificates', 'Death Certificates', 'file-text', '/death cert/i'],
        ['citizenship', 'Citizenship Certificates', 'badge-check', '/citizenship/i'],
        ['letters-of-no-impediment', 'Letters of No Impediment', 'mail-check', '/impediment/i'],
        ['document-legalization', 'Document Legalization', 'stamp', '/legali[sz]ation/i'],
        ['apostille', 'Apostille', 'stamp', '/apostille/i'],
        ['translation', 'Translation', 'languages', '/translation/i'],
        ['verification', 'Verification', 'scan-search', '/verification/i'],
        ['driving-permits', 'Driving Permits', 'id-card', '/driving permit/i'],
        ['fingerprints', 'Fingerprints', 'fingerprint', '/fingerprint/i'],
        ['background-screening', 'Background Screening', 'user-search', '/screening/i'],
    ];

    /** Product that is really a page, not a service - skipped. */
    private array $skipSlugs = ['clearance-central-your-premier-document-facilitation-partner-in-south-africa'];

    public function run(): void
    {
        $countryIds = [];
        foreach ($this->countries as $i => [$name, $iso]) {
            $countryIds[$iso] = Country::updateOrCreate(
                ['iso2' => $iso],
                ['name' => $name, 'slug' => Str::slug($name), 'sort_order' => $i]
            )->id;
        }

        $typeIds = [];
        foreach ($this->types as $i => [$slug, $name, $icon]) {
            $typeIds[$slug] = ServiceType::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'icon' => $icon, 'sort_order' => $i]
            )->id;
        }

        foreach ($this->load('products') as $i => $p) {
            // Empty slug = the "(Copy)" duplicates; the premier-partner product is a page.
            if ($p['slug'] === '' || in_array($p['slug'], $this->skipSlugs, true)) {
                continue;
            }

            $countryId = null;
            foreach ($this->countries as [$name, $iso, $rx]) {
                if (preg_match($rx, $p['title'])) { $countryId = $countryIds[$iso]; break; }
            }
            $typeId = null;
            foreach ($this->types as [$slug, , , $rx]) {
                if (preg_match($rx, $p['title'])) { $typeId = $typeIds[$slug]; break; }
            }

            $price = trim((string) ($p['price'] ?? ''));

            Service::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'wp_id' => $p['wp_id'],
                    'country_id' => $countryId,
                    'service_type_id' => $typeId,
                    'title' => $p['title'],
                    'short_description' => $this->clean($p['excerpt']),
                    'description' => $this->clean($p['content']),
                    'price' => $price !== '' ? $price : null,
                    'price_note' => $price === '' ? 'Request a quote' : null,
                    'legacy_image_url' => $p['featured_image'] ?: null,
                    'status' => $this->status($p),
                    'sort_order' => $i,
                ] + $this->seo($p)
            );
        }

        // Documents the applicant must supply for the SA Police Clearance (taken from the live product copy).
        // Other services start with no requirements; the admin adds them under Services -> Required documents.
        $sa = Service::where('slug', 'south-africa')->first();
        if ($sa && $sa->requirements()->count() === 0) {
            $sa->requirements()->createMany([
                ['label' => 'Completed SAPS 91(a) fingerprint application form', 'is_required' => true, 'sort_order' => 1],
                ['label' => "Certified copy of applicant's ID / Passport", 'is_required' => true, 'sort_order' => 2],
                ['label' => 'Proof of maiden / other surnames (e.g. certified marriage certificate)', 'is_required' => false,
                 'help' => 'Only needed if a maiden or other surname must appear on the certificate.', 'sort_order' => 3],
            ]);
        }
    }
}

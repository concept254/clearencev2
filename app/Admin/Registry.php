<?php

namespace App\Admin;

use App\Models\Branch;
use App\Models\Country;
use App\Models\Download;
use App\Models\EmailTemplate;
use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Slide;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;

/**
 * Describes every admin-editable resource. The generic CRUD controller and the
 * Vue Resource/Index + Resource/Form pages are driven entirely by this file:
 * add an entry here and it appears in the admin.
 */
class Registry
{
    private static function seo(): array
    {
        return [
            ['key' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'group' => 'SEO', 'rules' => 'nullable|string|max:255'],
            ['key' => 'seo_description', 'label' => 'Meta description', 'type' => 'textarea', 'group' => 'SEO', 'rules' => 'nullable|string|max:500'],
            ['key' => 'seo_focus_keyword', 'label' => 'Focus keyword', 'type' => 'text', 'group' => 'SEO', 'rules' => 'nullable|string|max:255'],
            ['key' => 'seo_canonical', 'label' => 'Canonical URL (optional)', 'type' => 'text', 'group' => 'SEO', 'rules' => 'nullable|string|max:255'],
            ['key' => 'seo_og_image', 'label' => 'Social share image', 'type' => 'image', 'group' => 'SEO', 'rules' => 'nullable|image|max:4096'],
            ['key' => 'seo_noindex', 'label' => 'Hide from search engines (noindex)', 'type' => 'boolean', 'group' => 'SEO'],
        ];
    }

    private static function status(): array
    {
        return ['key' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'published',
            'options' => [['value' => 'published', 'label' => 'Published'], ['value' => 'draft', 'label' => 'Draft']], 'rules' => 'required|in:published,draft'];
    }

    public static function all(): array
    {
        return [
            'services' => [
                'model' => Service::class, 'label' => 'Services', 'singular' => 'Service', 'icon' => 'briefcase',
                'search' => ['title', 'slug'], 'with' => ['country', 'type'], 'order' => ['sort_order', 'asc'],
                'requirements' => true,
                'columns' => [['key' => 'title', 'label' => 'Title'], ['key' => 'country.name', 'label' => 'Country'], ['key' => 'type.name', 'label' => 'Type'], ['key' => 'status', 'label' => 'Status']],
                'fields' => array_merge([
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug  (/product/{slug}/ - keep the old one for SEO)', 'type' => 'text', 'unique' => true, 'slug_from' => 'title', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'country_id', 'label' => 'Country', 'type' => 'select', 'options_from' => [Country::class, 'id', 'name'], 'nullable' => true, 'rules' => 'nullable|exists:countries,id'],
                    ['key' => 'service_type_id', 'label' => 'Service type', 'type' => 'select', 'options_from' => [ServiceType::class, 'id', 'name'], 'nullable' => true, 'rules' => 'nullable|exists:service_types,id'],
                    ['key' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'card_text', 'label' => 'Home page card text (used when the service is Featured)', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'description', 'label' => 'Full description (HTML)', 'type' => 'html', 'rules' => 'nullable|string'],
                    ['key' => 'price', 'label' => 'Price (leave empty for "Request a quote")', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                    ['key' => 'price_note', 'label' => 'Text shown instead of a price', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'turnaround', 'label' => 'Turnaround time', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['key' => 'is_featured', 'label' => 'Featured on the home page (first two are shown)', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'pages' => [
                'model' => Page::class, 'label' => 'Pages', 'singular' => 'Page', 'icon' => 'file',
                'search' => ['title', 'path'], 'order' => ['path', 'asc'],
                'columns' => [['key' => 'title', 'label' => 'Title'], ['key' => 'path', 'label' => 'URL path'], ['key' => 'template', 'label' => 'Template'], ['key' => 'status', 'label' => 'Status']],
                'fields' => array_merge([
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'path', 'label' => 'URL path (e.g. about-us/meet-the-team, no slashes at the ends)', 'type' => 'text', 'unique' => true, 'rules' => 'required|string|max:255'],
                    ['key' => 'template', 'label' => 'Template', 'type' => 'select', 'default' => 'default', 'options' => [
                        ['value' => 'default', 'label' => 'Standard content page'], ['value' => 'home', 'label' => 'Home'], ['value' => 'services', 'label' => 'Services grid'],
                        ['value' => 'contact', 'label' => 'Contact (branches + form)'], ['value' => 'faqs', 'label' => 'FAQs'], ['value' => 'testimonials', 'label' => 'Testimonials'],
                        ['value' => 'downloads', 'label' => 'Downloads'], ['value' => 'thank-you', 'label' => 'Thank you'],
                    ], 'rules' => 'required|string'],
                    ['key' => 'tagline', 'label' => 'Small heading (shown above the title)', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'content', 'label' => 'Content', 'type' => 'html', 'rules' => 'nullable|string'],
                    ['key' => 'hero_image', 'label' => 'Banner image (top of the page)', 'type' => 'image', 'group' => 'Images & video', 'rules' => 'nullable|image|max:6144'],
                    ['key' => 'side_image', 'label' => 'Side image (shown beside the content)', 'type' => 'image', 'group' => 'Images & video', 'rules' => 'nullable|image|max:6144'],
                    ['key' => 'video_url', 'label' => 'YouTube video link (optional)', 'type' => 'text', 'group' => 'Images & video', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'video_title', 'label' => 'Video heading', 'type' => 'text', 'group' => 'Images & video', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'extras', 'label' => 'Extra sections to show under the content', 'type' => 'checkboxes', 'group' => 'Extra sections', 'options' => [
                        ['value' => 'team', 'label' => 'Meet the team'], ['value' => 'faqs', 'label' => 'Frequently asked questions'],
                        ['value' => 'testimonials', 'label' => 'Testimonials + video'], ['value' => 'downloads', 'label' => 'Useful downloads'],
                        ['value' => 'cta', 'label' => 'Call-to-action banner'],
                    ], 'rules' => 'nullable|array'],
                    self::status(),
                ], self::seo()),
            ],
            'faqs' => [
                'model' => Faq::class, 'label' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'help',
                'search' => ['question'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'question', 'label' => 'Question'], ['key' => 'status', 'label' => 'Status']],
                'fields' => array_merge([
                    ['key' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'question', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'answer', 'label' => 'Answer (HTML)', 'type' => 'html', 'rules' => 'nullable|string'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'testimonials' => [
                'model' => Testimonial::class, 'label' => 'Testimonials', 'singular' => 'Testimonial', 'icon' => 'quote',
                'search' => ['name', 'message'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Name'], ['key' => 'position', 'label' => 'Detail'], ['key' => 'status', 'label' => 'Status']],
                'fields' => array_merge([
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'name', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'position', 'label' => 'Detail (e.g. UK, SA police clearance)', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'country_code', 'label' => 'Country code for flag (2 letters, e.g. GB)', 'type' => 'text', 'rules' => 'nullable|string|size:2'],
                    ['key' => 'message', 'label' => 'Message', 'type' => 'textarea', 'rules' => 'required|string'],
                    ['key' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'branches' => [
                'model' => Branch::class, 'label' => 'Branches / contacts', 'singular' => 'Branch', 'icon' => 'map',
                'search' => ['name'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Branch'], ['key' => 'email', 'label' => 'Email'], ['key' => 'phone', 'label' => 'Phone']],
                'fields' => array_merge([
                    ['key' => 'name', 'label' => 'Branch name (country)', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'name', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'country_code', 'label' => 'Country code for flag (2 letters)', 'type' => 'text', 'rules' => 'nullable|string|size:2'],
                    ['key' => 'regional_manager', 'label' => 'Regional manager', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text', 'rules' => 'nullable|email|max:255'],
                    ['key' => 'phone', 'label' => 'Phone(s)', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'fax', 'label' => 'Fax', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'physical_address', 'label' => 'Address', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'postal_address', 'label' => 'Postal address', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'map_query', 'label' => 'Map search text (e.g. the full street address). Leave empty to use coordinates', 'type' => 'text', 'group' => 'Map', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'latitude', 'label' => 'Latitude', 'type' => 'number', 'group' => 'Map', 'rules' => 'nullable|numeric'],
                    ['key' => 'longitude', 'label' => 'Longitude', 'type' => 'number', 'group' => 'Map', 'rules' => 'nullable|numeric'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'team' => [
                'model' => TeamMember::class, 'label' => 'Team', 'singular' => 'Team member', 'icon' => 'users',
                'search' => ['name'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Name'], ['key' => 'position', 'label' => 'Position']],
                'fields' => array_merge([
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'name', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'position', 'label' => 'Position', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'downloads' => [
                'model' => Download::class, 'label' => 'Downloads', 'singular' => 'Download', 'icon' => 'download',
                'search' => ['title'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'title', 'label' => 'Title'], ['key' => 'slug', 'label' => 'Slug']],
                'fields' => array_merge([
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'title', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'intro', 'label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ['key' => 'file_path', 'label' => 'File (PDF / Word)', 'type' => 'file', 'rules' => 'nullable|file|max:10240'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    self::status(),
                ], self::seo()),
            ],
            'slides' => [
                'model' => Slide::class, 'label' => 'Home slides', 'singular' => 'Slide', 'icon' => 'image',
                'search' => ['title'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'title', 'label' => 'Title'], ['key' => 'is_active', 'label' => 'Active']],
                'fields' => [
                    ['key' => 'subtitle', 'label' => 'Sub title (small text above the title)', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'intro', 'label' => 'Intro text', 'type' => 'textarea', 'rules' => 'nullable|string|max:600'],
                    ['key' => 'button_label', 'label' => 'Button 1 label', 'type' => 'text', 'group' => 'Buttons', 'rules' => 'nullable|string|max:100'],
                    ['key' => 'button_url', 'label' => 'Button 1 link', 'type' => 'text', 'group' => 'Buttons', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'button2_label', 'label' => 'Button 2 label', 'type' => 'text', 'group' => 'Buttons', 'rules' => 'nullable|string|max:100'],
                    ['key' => 'button2_url', 'label' => 'Button 2 link', 'type' => 'text', 'group' => 'Buttons', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'image', 'label' => 'Background image (wide, at least 1600px)', 'type' => 'image', 'group' => 'Background', 'rules' => 'nullable|image|max:6144'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'menu-items' => [
                'model' => MenuItem::class, 'label' => 'Menus', 'singular' => 'Menu link', 'icon' => 'menu',
                'search' => ['label', 'url'], 'order' => ['menu', 'asc'],
                'columns' => [['key' => 'menu', 'label' => 'Menu'], ['key' => 'label', 'label' => 'Label'], ['key' => 'url', 'label' => 'Link'], ['key' => 'is_active', 'label' => 'Active']],
                'fields' => [
                    ['key' => 'menu', 'label' => 'Menu', 'type' => 'select', 'options' => [
                        ['value' => 'header', 'label' => 'Header'], ['value' => 'footer_pcc', 'label' => "Footer: PCC's"], ['value' => 'footer_about', 'label' => 'Footer: About'],
                        ['value' => 'footer_sa', 'label' => 'Footer: SA Services'], ['value' => 'footer_legal', 'label' => 'Footer: legal row'],
                    ], 'rules' => 'required|string'],
                    ['key' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'url', 'label' => 'Link (e.g. /about-us/)', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    ['key' => 'new_tab', 'label' => 'Open in a new tab', 'type' => 'boolean'],
                    ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'redirects' => [
                'model' => Redirect::class, 'label' => 'Redirects', 'singular' => 'Redirect', 'icon' => 'arrow',
                'search' => ['from_path', 'to_path'], 'order' => ['from_path', 'asc'], 'super' => true,
                'columns' => [['key' => 'from_path', 'label' => 'From'], ['key' => 'to_path', 'label' => 'To'], ['key' => 'status_code', 'label' => 'Code'], ['key' => 'hits', 'label' => 'Hits']],
                'fields' => [
                    ['key' => 'from_path', 'label' => 'From path (e.g. /old-page)', 'type' => 'text', 'unique' => true, 'rules' => 'required|string|max:255'],
                    ['key' => 'to_path', 'label' => 'To (path or full URL)', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'status_code', 'label' => 'Type', 'type' => 'select', 'default' => 301, 'options' => [['value' => 301, 'label' => '301 permanent'], ['value' => 302, 'label' => '302 temporary']], 'rules' => 'required|in:301,302'],
                    ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'countries' => [
                'model' => Country::class, 'label' => 'Countries', 'singular' => 'Country', 'icon' => 'globe',
                'search' => ['name', 'iso2'], 'order' => ['name', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Country'], ['key' => 'iso2', 'label' => 'ISO code']],
                'fields' => [
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'iso2', 'label' => 'ISO 2-letter code (drives the flag, e.g. ZA)', 'type' => 'text', 'unique' => true, 'rules' => 'required|string|size:2'],
                    ['key' => 'slug', 'label' => 'Slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'name', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                    ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'service-types' => [
                'model' => ServiceType::class, 'label' => 'Service types', 'singular' => 'Service type', 'icon' => 'tag',
                'search' => ['name'], 'order' => ['sort_order', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Name'], ['key' => 'slug', 'label' => 'Slug']],
                'fields' => [
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'slug', 'label' => 'Slug', 'type' => 'text', 'unique' => true, 'slug_from' => 'name', 'rules' => 'nullable|string|max:255'],
                    ['key' => 'icon', 'label' => 'Icon name', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer'],
                ],
            ],
            'subscribers' => [
                'model' => Subscriber::class, 'label' => 'Newsletter subscribers', 'singular' => 'Subscriber', 'icon' => 'send',
                'search' => ['email', 'name'], 'order' => ['id', 'desc'], 'no_create' => true,
                'columns' => [['key' => 'email', 'label' => 'Email'], ['key' => 'name', 'label' => 'Name'], ['key' => 'source', 'label' => 'Source'], ['key' => 'created_at', 'label' => 'Joined']],
                'fields' => [
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text', 'unique' => true, 'rules' => 'required|email|max:190'],
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                ],
            ],
            'email-templates' => [
                'model' => EmailTemplate::class, 'label' => 'Email templates', 'singular' => 'Email template', 'icon' => 'mail',
                'search' => ['key', 'subject'], 'order' => ['key', 'asc'], 'super' => true, 'no_create' => true, 'no_delete' => true,
                'columns' => [['key' => 'key', 'label' => 'Template'], ['key' => 'subject', 'label' => 'Subject'], ['key' => 'is_active', 'label' => 'Active']],
                'fields' => [
                    ['key' => 'subject', 'label' => 'Subject  (placeholders: {name} {reference} {service} {status} {note} {site_name})', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'body', 'label' => 'Body (HTML; placeholders: {name} {email} {phone} {location} {reference} {service} {status} {message} {note} {link} {admin_link})', 'type' => 'html', 'rules' => 'required|string'],
                    ['key' => 'is_active', 'label' => 'Send this email', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'users' => [
                'model' => User::class, 'label' => 'Users', 'singular' => 'User', 'icon' => 'user', 'super' => true,
                'search' => ['name', 'email'], 'order' => ['name', 'asc'],
                'columns' => [['key' => 'name', 'label' => 'Name'], ['key' => 'email', 'label' => 'Email'], ['key' => 'role', 'label' => 'Role'], ['key' => 'is_active', 'label' => 'Active']],
                'fields' => [
                    ['key' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text', 'unique' => true, 'rules' => 'required|email|max:255'],
                    ['key' => 'role', 'label' => 'Role', 'type' => 'select', 'default' => 'applicant', 'options' => [
                        ['value' => 'applicant', 'label' => 'Applicant'], ['value' => 'staff', 'label' => 'Staff'], ['value' => 'super_admin', 'label' => 'Super admin'],
                    ], 'rules' => 'required|in:applicant,staff,super_admin'],
                    ['key' => 'phone', 'label' => 'Phone', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                    ['key' => 'password', 'label' => 'Password (leave empty to keep the current one)', 'type' => 'password', 'rules' => 'nullable|string|min:8'],
                    ['key' => 'is_active', 'label' => 'Active (can sign in)', 'type' => 'boolean', 'default' => true],
                ],
            ],
        ];
    }

    public static function get(string $slug): array
    {
        $all = self::all();
        abort_unless(isset($all[$slug]), 404);

        return $all[$slug] + ['slug' => $slug];
    }

    /** Sidebar groups for the admin layout. */
    public static function nav(bool $super): array
    {
        $groups = [
            'Content' => ['services', 'pages', 'faqs', 'testimonials', 'branches', 'team', 'downloads', 'slides'],
            'Catalogue' => ['countries', 'service-types'],
            'Site' => ['menu-items', 'redirects', 'subscribers', 'email-templates'],
            'System' => ['users'],
        ];
        $all = self::all();
        $out = [];
        foreach ($groups as $name => $slugs) {
            $items = [];
            foreach ($slugs as $slug) {
                if (! empty($all[$slug]['super']) && ! $super) { continue; }
                $items[] = ['slug' => $slug, 'label' => $all[$slug]['label']];
            }
            if ($items) { $out[] = ['name' => $name, 'items' => $items]; }
        }

        return $out;
    }
}

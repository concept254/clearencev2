<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Branch;
use App\Models\Download;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\Subscriber;
use App\Models\Country;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function home()
    {
        $page = Page::where('path', 'home')->first() ?? new Page();
        $seo = $page->seo(Setting::get('home_title') ?: Setting::get('site_name'), Setting::get('home_description'), false);

        $published = fn ($q) => $q->where('status', 'published');

        $featured = Service::published()->where('is_featured', true)->with(['country', 'type'])->orderBy('sort_order')->limit(2)->get();
        if ($featured->count() < 2) { // fall back to the two flagship services until editors flag their own
            $featured = Service::published()->whereIn('slug', ['south-africa', 'zimbabwe'])->with(['country', 'type'])->get();
        }

        return view('site.home', [
            'seo' => $seo,
            'slides' => Slide::active()->get(),
            'featured' => $featured,
            'popular' => Country::withCount(['services' => $published])->orderByDesc('services_count')->limit(8)->get()->where('services_count', '>', 0),
            'types' => ServiceType::withCount(['services' => $published])->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::published()->get(),
            'faqs' => Faq::published()->limit(6)->get(),
            'downloads' => Download::published()->limit(3)->get(),
            'countryCount' => Country::whereHas('services', $published)->count(),
            'serviceCount' => Service::published()->count(),
        ]);
    }

    public function service(string $slug)
    {
        $service = Service::published()->where('slug', $slug)->with(['country', 'type', 'requirements'])->firstOrFail();

        $related = Service::published()->where('id', '!=', $service->id)
            ->where($service->country_id ? 'country_id' : 'service_type_id', $service->country_id ?: $service->service_type_id)
            ->with(['country', 'type'])->orderBy('sort_order')->limit(3)->get();

        $seo = $service->seo(null, Str::limit(trim(strip_tags((string) $service->short_description)), 160));
        $seo['og_image'] ??= $service->image_url;

        $faqs = Faq::published()->limit(4)->get();

        return view('site.service', compact('service', 'related', 'seo', 'faqs'));
    }

    public function faq(string $slug)
    {
        $f = Faq::published()->where('slug', $slug)->firstOrFail();

        return view('site.single', [
            'seo' => $f->seo(), 'title' => $f->question, 'body' => $f->answer, 'crumbs' => [['FAQ’s', '/faqs/']],
        ]);
    }

    public function testimonial(string $slug)
    {
        $t = Testimonial::published()->where('slug', $slug)->firstOrFail();

        return view('site.single', [
            'seo' => $t->seo(), 'title' => $t->name, 'subtitle' => $t->position, 'body' => '<p>' . e($t->message) . '</p>',
            'crumbs' => [['Testimonials', '/testimonials/']],
        ]);
    }

    public function branch(string $slug)
    {
        $b = Branch::published()->where('slug', $slug)->firstOrFail();
        $body = '<p><strong>Email:</strong> ' . e($b->email) . '<br><strong>Phone:</strong> ' . e($b->phone)
            . '</p><p><strong>Address:</strong><br>' . nl2br(e($b->physical_address)) . '</p>';

        return view('site.single', ['seo' => $b->seo(), 'title' => $b->name, 'body' => $body, 'crumbs' => [['Contact us', '/contact-us/']]]);
    }

    public function staff(string $slug)
    {
        $m = TeamMember::published()->where('slug', $slug)->firstOrFail();

        return view('site.single', [
            'seo' => $m->seo(), 'title' => $m->name, 'subtitle' => $m->position, 'body' => '<p>' . nl2br(e($m->intro)) . '</p>',
            'image' => $m->image_url, 'crumbs' => [['Meet the Team', '/about-us/meet-the-team/']],
        ]);
    }

    public function download(string $slug)
    {
        $d = Download::published()->where('slug', $slug)->firstOrFail();

        return view('site.single', [
            'seo' => $d->seo(), 'title' => $d->title, 'body' => '<p>' . e($d->intro) . '</p>',
            'cta' => ['label' => 'Download form', 'url' => $d->file_url], 'crumbs' => [['Downloads', '/downloads/']],
        ]);
    }

    /** Catch-all for CMS pages (path preserved from WordPress, e.g. about-us/meet-the-team). */
    public function page(Request $request, string $path)
    {
        $path = trim($path, '/');
        if ($path === 'home') {
            return redirect('/', 301);
        }

        $page = Page::published()->where('path', $path)->firstOrFail();
        $seo = $page->seo();
        $data = compact('page', 'seo') + $this->extras($page);

        return match ($page->template) {
            'services' => view('site.services', $data + $this->serviceFilters()),
            'contact' => view('site.contact', $data + ['branches' => Branch::published()->get()]),
            'faqs' => view('site.faqs', $data + ['faqs' => Faq::published()->get()]),
            'testimonials' => view('site.testimonials', $data + ['testimonials' => Testimonial::published()->get()]),
            'downloads' => view('site.downloads', $data + ['downloads' => Download::published()->get()]),
            'thank-you' => view('site.thank-you', $data + ['testimonials' => Testimonial::published()->limit(3)->get()]),
            default => view('site.page', $data),
        };
    }

    /** Extra sections an editor can switch on for a page (Pages > Extra sections). */
    private function extras(Page $page): array
    {
        return [
            'team' => $page->hasExtra('team') ? TeamMember::published()->get() : collect(),
            'extraFaqs' => $page->hasExtra('faqs') ? Faq::published()->limit(6)->get() : collect(),
            'extraTestimonials' => $page->hasExtra('testimonials') ? Testimonial::published()->get() : collect(),
            'extraDownloads' => $page->hasExtra('downloads') ? Download::published()->limit(6)->get() : collect(),
            'showCta' => $page->hasExtra('cta'),
        ];
    }

    private function serviceFilters(): array
    {
        $services = Service::published()->with(['country', 'type'])->orderBy('sort_order')->get();
        $typeCounts = $services->groupBy('service_type_id')->map->count();
        $countryCounts = $services->groupBy('country_id')->map->count();

        return [
            'services' => $services,
            'types' => ServiceType::orderBy('sort_order')->get()->filter(fn ($t) => ($typeCounts[$t->id] ?? 0) > 0)->values(),
            'countries' => $services->pluck('country')->filter()->unique('id')->sortBy('name')->values(),
            'typeCounts' => $typeCounts,
            'countryCounts' => $countryCounts,
        ];
    }

    public function contactSubmit(Request $request, Notifier $notifier)
    {
        if ($request->filled('website')) { // honeypot
            return redirect('/thank-you/');
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'location' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:3000',
        ]);

        $application = Application::create([
            'user_id' => $request->user()?->id,
            'full_name' => $data['name'],
            'email' => $data['email'],
            'location' => $data['location'] ?? null,
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'form_data' => ['source' => 'contact-form'],
        ]);
        $notifier->applicationReceived($application);

        return redirect('/thank-you/')->with('success', 'Thank you. Your enquiry reference is ' . $application->reference . '.');
    }

    public function subscribe(Request $request)
    {
        if ($request->filled('website')) { // honeypot
            return back();
        }
        $data = $request->validate(['email' => 'required|email|max:190', 'name' => 'nullable|string|max:120']);

        Subscriber::updateOrCreate(
            ['email' => strtolower($data['email'])],
            ['name' => $data['name'] ?? null, 'source' => $request->input('source', 'site'), 'unsubscribed_at' => null]
        );

        return back()->with('newsletter', 'You are subscribed. Thank you!');
    }

    public function sitemap()
    {
        $urls = [[url('/'), null]];
        $add = function ($items, callable $path) use (&$urls) {
            foreach ($items as $i) {
                $urls[] = [url($path($i)) . '/', $i->updated_at?->toAtomString()];
            }
        };
        $add(Page::published()->where('seo_noindex', false)->whereNotIn('template', ['home', 'thank-you'])->get(), fn ($p) => '/' . $p->path);
        $add(Service::published()->where('seo_noindex', false)->get(), fn ($s) => '/product/' . $s->slug);
        $add(Faq::published()->get(), fn ($f) => '/faq/' . $f->slug);
        $add(Testimonial::published()->get(), fn ($t) => '/testimonial/' . $t->slug);
        $add(Branch::published()->get(), fn ($b) => '/store/' . $b->slug);
        $add(TeamMember::published()->get(), fn ($m) => '/staff/' . $m->slug);
        $add(Download::published()->get(), fn ($d) => '/download/' . $d->slug);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$loc, $mod]) {
            $xml .= '  <url><loc>' . e($loc) . '</loc>' . ($mod ? '<lastmod>' . $mod . '</lastmod>' : '') . '</url>' . "\n";
        }

        return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $txt = "User-agent: *\nDisallow: /admin\nDisallow: /portal\nDisallow: /apply\nDisallow: /login\nDisallow: /register\n\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($txt, 200, ['Content-Type' => 'text/plain']);
    }
}

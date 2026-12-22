@extends('site.layout')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $s('site_name'), 'url' => url('/'),
    'logo' => url('/images/logo.webp'), 'email' => $s('email'), 'telephone' => $s('phone_primary'),
    'sameAs' => array_values(array_filter([$s('facebook'), $s('twitter'), $s('instagram'), $s('linkedin'), $s('youtube')])),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
{{-- ============ HERO SLIDER ============ --}}
<section class="relative isolate overflow-hidden bg-brand-950 text-white" data-slider data-autoplay="7500" aria-roledescription="carousel" aria-label="Highlights">
    <div class="hero-track">
        @forelse($slides as $i => $slide)
            <article class="hero-slide" data-slide aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
                <div class="hero-bg" @if($slide->image_url) style="background-image:url('{{ $slide->image_url }}')" @endif></div>
                <div class="hero-overlay"></div>
                <div class="shape-grid absolute inset-0 opacity-25"></div>
                <div class="container-cc relative z-10 pb-36 pt-16 lg:pb-44">
                    <div class="hero-content max-w-3xl">
                        @if($slide->subtitle)<p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[.18em] text-accent ring-1 ring-white/20 backdrop-blur"><x-icon name="shield-check" class="h-4 w-4" />{{ $slide->subtitle }}</p>@else<span></span>@endif
                        @if($i === 0)<h1 class="text-4xl font-extrabold leading-[1.05] !text-white sm:text-6xl lg:text-7xl">{{ $slide->title }}</h1>
                        @else<h2 class="text-4xl font-extrabold leading-[1.05] !text-white sm:text-6xl lg:text-7xl">{{ $slide->title }}</h2>@endif
                        @if($slide->intro)<p class="mt-6 max-w-2xl text-lg leading-relaxed text-brand-100 sm:text-xl">{{ $slide->intro }}</p>@else<span></span>@endif
                        <div class="mt-9 flex flex-wrap gap-3">
                            @if($slide->button_label)<a href="{{ $slide->button_url }}" class="btn btn-accent px-7 py-3.5 text-base shadow-lg shadow-accent/30">{{ $slide->button_label }} <x-icon name="arrow-right" class="h-5 w-5" /></a>@endif
                            @if($slide->button2_label)<a href="{{ $slide->button2_url }}" class="btn border border-white/40 px-7 py-3.5 text-base text-white backdrop-blur hover:bg-white/15">{{ $slide->button2_label }}</a>@endif
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <article class="hero-slide is-active">
                <div class="hero-overlay"></div>
                <div class="container-cc relative z-10 pb-36 pt-16 lg:pb-44"><div class="hero-content max-w-3xl">
                    <span></span><h1 class="text-5xl font-extrabold !text-white sm:text-7xl">{{ $s('home_hero_title', 'Police Clearance Certificates') }}</h1>
                    <p class="mt-6 text-xl text-brand-100">{{ $s('home_hero_text') }}</p>
                    <div class="mt-9 flex gap-3"><a href="/apply" class="btn btn-accent px-7 py-3.5 text-base">Start your application</a><a href="/how-it-works/" class="btn border border-white/40 px-7 py-3.5 text-base text-white">Learn more</a></div>
                </div></div>
            </article>
        @endforelse
    </div>

    @if($slides->count() > 1)
        <div class="absolute inset-x-0 bottom-24 z-20 lg:bottom-28">
            <div class="container-cc flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5" role="tablist" aria-label="Choose slide">
                    @foreach($slides as $i => $slide)<button type="button" data-dot class="hero-dot {{ $i === 0 ? 'is-active' : '' }}" aria-label="Go to slide {{ $i + 1 }}"></button>@endforeach
                </div>
                <div class="flex items-center gap-4">
                    <span data-counter class="hidden text-sm font-semibold tracking-widest text-white/80 sm:inline">01 / {{ str_pad($slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" data-prev class="hero-arrow" aria-label="Previous slide"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                    <button type="button" data-next class="hero-arrow" aria-label="Next slide"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                </div>
            </div>
        </div>
        <div class="hero-progress absolute inset-x-0 bottom-0 z-20"><span data-progress></span></div>
    @endif
</section>

{{-- ============ OVERLAPPING CARDS + SEARCH ============ --}}
<section class="relative z-30 -mt-20 lg:-mt-28">
    <div class="container-cc grid gap-6 lg:grid-cols-3">
        @foreach($featured as $f)
            <article class="reveal group overflow-hidden rounded-3xl bg-white shadow-2xl shadow-brand-900/15 ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-2" style="--d: {{ $loop->index * 100 }}ms">
                <a href="/product/{{ $f->slug }}/" class="block overflow-hidden" aria-label="{{ $f->title }}">
                    @if($f->country)<span class="fi fi-{{ strtolower($f->country->iso2) }} block transition duration-700 group-hover:scale-105" style="width:100%;height:11rem;line-height:1;background-size:cover;background-position:center"></span>@endif
                </a>
                <div class="p-6">
                    <h3 class="font-display text-xl font-extrabold text-brand-700"><a href="/product/{{ $f->slug }}/">{{ $f->title }}</a></h3>
                    <p class="mt-3 text-sm leading-relaxed">{{ $f->card_text ?: \Illuminate\Support\Str::limit(strip_tags((string) $f->short_description), 220) }}</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="/product/{{ $f->slug }}/" class="btn btn-outline btn-sm">Read more</a>
                        <a href="/apply?service={{ $f->slug }}" class="btn btn-primary btn-sm">Apply now <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                    </div>
                </div>
            </article>
        @endforeach

        {{-- search card --}}
        <article class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600 p-7 text-white shadow-2xl shadow-brand-900/25" style="--d:200ms">
            <div class="shape-grid absolute inset-0 opacity-25"></div>
            <div class="absolute -right-12 -top-12 h-40 w-40 rounded-full bg-accent/30 blur-3xl"></div>
            <div class="relative">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white/15"><x-icon name="search" class="h-6 w-6" /></span>
                <h3 class="mt-4 text-xl font-extrabold !text-white">{{ $s('home_finder_title', 'Find your police clearance') }}</h3>
                <p class="mt-1 text-sm text-brand-100">{{ $s('home_finder_text') }}</p>
                <form action="/services/" method="get" class="mt-5">
                    <label for="hero-q" class="sr-only">Search services</label>
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input id="hero-q" name="q" type="search" autocomplete="off" placeholder="Country or service..." class="w-full rounded-xl border-0 bg-white py-3.5 pl-11 pr-4 text-sm text-navy outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-accent/50">
                    </div>
                    <button class="btn btn-accent mt-3 w-full py-3">Search services</button>
                </form>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach($popular->take(6) as $c)
                        <a href="/services/?country={{ strtolower($c->iso2) }}" class="inline-flex items-center gap-1.5 rounded-full bg-white/10 py-1 pl-1 pr-3 text-xs font-semibold ring-1 ring-white/15 transition hover:bg-white/25"><x-flag :iso="$c->iso2" :size="20" />{{ $c->name }}</a>
                    @endforeach
                </div>
            </div>
        </article>
    </div>
</section>

{{-- ============ TRUST STRIP ============ --}}
<section class="py-14">
    <div class="container-cc grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['globe', $countryCount, 'Countries served', true],
            ['briefcase', $serviceCount, 'Document services', true],
            ['clock', 72, 'Hour Zimbabwean PCC turnaround', true],
            ['award', null, 'Money back guarantee', false],
        ] as $i => [$icon, $n, $label, $counter])
            <div class="reveal flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" style="--d: {{ $i * 80 }}ms">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-500/30"><x-icon :name="$icon" class="h-7 w-7" /></span>
                <div>
                    @if($counter)<p class="font-display text-3xl font-extrabold text-navy"><span data-count="{{ $n }}">0</span>@if($n == 72)<span class="text-brand-600"> hrs</span>@endif</p>
                    @else<p class="font-display text-xl font-extrabold leading-tight text-navy">100%</p>@endif
                    <p class="text-sm">{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ ABOUT INTRO ============ --}}
<section class="overflow-hidden py-16">
    <div class="container-cc grid items-center gap-14 lg:grid-cols-2">
        <div class="reveal relative mx-auto w-full max-w-xl">
            <div class="absolute -left-5 -top-5 h-full w-full rounded-[2rem] border-2 border-accent/60"></div>
            <div class="absolute -bottom-6 -right-6 -z-10 h-40 w-40 rounded-full bg-brand-100"></div>
            @if($s('home_about_image'))<img src="{{ \App\Support\Media::legacy($s('home_about_image')) }}" alt="Clearance Central consultant" loading="lazy" class="relative aspect-[4/5] w-full rounded-[2rem] object-cover shadow-2xl">
            @else<div class="relative grid aspect-[4/5] w-full place-items-center rounded-[2rem] bg-gradient-to-br from-brand-700 to-brand-500 text-white"><x-icon name="users" class="h-24 w-24 opacity-60" /></div>@endif
            <div class="absolute -bottom-6 left-6 flex items-center gap-3 rounded-2xl bg-white p-4 pr-6 shadow-xl ring-1 ring-slate-200">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-accent text-navy"><x-icon name="building" class="h-6 w-6" /></span>
                <div><p class="font-display text-sm font-extrabold text-navy">Johannesburg &amp; Harare</p><p class="text-xs">Offices &amp; agents across Africa</p></div>
            </div>
        </div>
        <div class="reveal" style="--d:120ms">
            <x-section-heading :eyebrow="$s('home_about_eyebrow')" :title="$s('home_about_title')" class="!max-w-none" />
            <div class="prose-cc prose-check mt-6 text-[15px]">{!! \App\Support\Media::html($s('home_about_body')) !!}</div>
            @if($s('home_about_notice'))
                <div class="mt-6 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"><x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" /><p class="font-semibold italic">{{ $s('home_about_notice') }}</p></div>
            @endif
            <div class="mt-8 flex flex-wrap gap-3"><a href="/apply" class="btn btn-primary px-6 py-3">Start your application</a><a href="/about-us/" class="btn btn-outline px-6 py-3">More about us</a></div>
        </div>
    </div>
</section>

{{-- ============ SERVICE CATEGORIES ============ --}}
<section class="relative bg-surface py-20">
    <div class="shape-grid-dark absolute inset-0 opacity-60"></div>
    <div class="container-cc relative">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-heading eyebrow="What we offer" title="Every document service in one place" text="Pick a category to see the countries and requirements." />
            <a href="/services/" class="reveal btn btn-outline">All services <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($types->where('services_count', '>', 0) as $type)
                <a href="/services/?type={{ $type->slug }}" class="reveal group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl" style="--d: {{ ($loop->index % 4) * 70 }}ms">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white group-hover:rotate-3"><x-icon :name="$type->icon ?? 'file-text'" class="h-7 w-7" /></span>
                    <h3 class="mt-5 font-display text-lg font-bold text-navy">{{ $type->name }}</h3>
                    <p class="mt-1 text-sm">{{ $type->services_count }} {{ \Illuminate\Support\Str::plural('service', $type->services_count) }}</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">Browse <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
                    <span class="absolute -bottom-8 -right-8 h-24 w-24 rounded-full bg-brand-100/60 transition duration-500 group-hover:scale-150"></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="py-20">
    <div class="container-cc">
        <x-section-heading eyebrow="How it works" title="Four simple steps, tracked online" text="Apply from anywhere in the world and follow every step in your own account." center />
        <ol class="relative mt-14 grid gap-8 md:grid-cols-4">
            <div class="absolute left-[12%] right-[12%] top-9 hidden border-t-2 border-dashed border-brand-200 md:block"></div>
            @foreach([['search', 'Choose your service', 'Find your country and the document you need.'], ['upload', 'Apply & upload', 'Complete the form and upload your documents securely.'], ['shield-check', 'We handle it', 'Our team submits and follows up on your behalf.'], ['package', 'Track & receive', 'Watch progress online, then receive your certificate.']] as $i => [$icon, $h, $p])
                <li class="reveal relative text-center" style="--d: {{ $i * 110 }}ms">
                    <span class="relative z-10 mx-auto grid h-[4.5rem] w-[4.5rem] place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-xl shadow-brand-500/30 ring-8 ring-white"><x-icon :name="$icon" class="h-8 w-8" /></span>
                    <span class="absolute left-1/2 top-0 z-20 -ml-10 grid h-7 w-7 -translate-y-1 place-items-center rounded-full bg-accent text-xs font-extrabold text-navy">{{ $i + 1 }}</span>
                    <h3 class="mt-5 font-display text-lg font-bold">{{ $h }}</h3>
                    <p class="mx-auto mt-1 max-w-[16rem] text-sm">{{ $p }}</p>
                </li>
            @endforeach
        </ol>
        <div class="mt-12 text-center"><a href="/how-it-works/" class="btn btn-outline">Read the full process</a></div>
    </div>
</section>

{{-- ============ WHY US ============ --}}
<section class="relative overflow-hidden bg-brand-950 py-20 text-white">
    <div class="shape-grid absolute inset-0 opacity-25"></div>
    <div class="absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-500/30 blur-3xl"></div>
    <div class="container-cc relative">
        <x-section-heading eyebrow="Why Clearance Central" title="Convenience you can trust" text="We eliminate the stress of applying for national documents." light />
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['award', 'Money back guarantee', 'A complete money back guarantee should we fail to deliver within the stipulated timelines.'],
                ['clock', '72 hours for Zimbabwean PCCs', 'Zimbabwe police clearance for clients abroad, completed in 72 hours or your money back.'],
                ['map-pin', 'Offices in Johannesburg & Harare', 'A dedicated team of industry professionals on the ground where your documents are processed.'],
                ['globe', 'Agents across Africa', 'A remote network of credible Clearance Central representatives across the continent.'],
                ['lock', 'Secure by design', 'Upload documents to a private account. Only you and our team can see them.'],
                ['zap', 'Track every step', 'Follow your application online, get email updates and message us from your account.'],
            ] as $i => [$icon, $h, $p])
                <div class="reveal glass rounded-2xl p-6 transition hover:bg-white/15" style="--d: {{ ($i % 3) * 90 }}ms">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-accent text-navy"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <h3 class="mt-4 font-display text-lg font-bold !text-white">{{ $h }}</h3>
                    <p class="mt-2 text-sm text-brand-100">{{ $p }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CTA BAND ============ --}}
<x-cta-band :eyebrow="$s('home_cta_eyebrow')" :title="$s('home_cta_title')" :text="$s('home_cta_text')" :label="$s('home_cta_label', 'Free Consultation')" :url="$s('home_cta_url', '/contact-us/')"
            label2="Start application" url2="/apply" :image="\App\Support\Media::legacy($s('home_cta_image'))" />

{{-- ============ TESTIMONIALS + VIDEO ============ --}}
@if($testimonials->count())<x-testimonials-section :testimonials="$testimonials" />@endif

{{-- ============ FAQ + DOWNLOADS ============ --}}
<section class="py-20">
    <div class="container-cc grid gap-12 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-section-heading eyebrow="FAQ" title="Frequently asked questions" />
            <div class="mt-8"><x-faq-list :faqs="$faqs" /></div>
            <a href="/faqs/" class="mt-6 inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline">See all questions <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
        <div class="space-y-6">
            <div class="reveal card p-6">
                <h3 class="flex items-center gap-2 font-display text-lg font-bold"><x-icon name="download" class="h-5 w-5 text-brand-600" /> Useful downloads</h3>
                <ul class="mt-4 space-y-2">
                    @foreach($downloads as $d)
                        <li><a href="/download/{{ $d->slug }}/" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm font-semibold text-navy transition hover:border-brand-300 hover:bg-brand-50"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="file-text" /></span><span class="line-clamp-2">{{ $d->title }}</span></a></li>
                    @endforeach
                </ul>
                <a href="/downloads/" class="mt-4 inline-block text-sm font-semibold text-brand-700 hover:underline">All downloads &rarr;</a>
            </div>
            <div class="reveal relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-800 to-brand-600 p-6 text-white" style="--d:120ms">
                <div class="shape-grid absolute inset-0 opacity-30"></div>
                <div class="relative"><x-icon name="headphones" class="h-8 w-8 text-accent" /><h3 class="mt-3 text-lg font-bold !text-white">Still have questions?</h3><p class="mt-1 text-sm text-brand-100">Our team is happy to help.</p>
                    <a href="/contact-us/" class="btn btn-accent mt-4">Contact us</a></div>
            </div>
        </div>
    </div>
</section>
@endsection

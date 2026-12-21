@extends('site.layout')

@php
    $price = $service->price ? 'R ' . number_format($service->price, 0, '.', ' ') : ($service->price_note ?: 'Request a quote');
    $wa = 'https://wa.me/' . preg_replace('/\D+/', '', (string) $s('whatsapp_number')) . '?text=' . rawurlencode('Hi, I would like to enquire about: ' . $service->title);
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $service->title,
    'description' => \Illuminate\Support\Str::limit(trim(strip_tags((string) ($service->short_description ?: $service->description))), 300),
    'provider' => ['@type' => 'Organization', 'name' => $s('site_name'), 'url' => url('/')],
    'areaServed' => $service->country?->name,
    'url' => url('/product/' . $service->slug . '/'),
    'offers' => $service->price ? ['@type' => 'Offer', 'priceCurrency' => $service->currency, 'price' => (string) $service->price] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => url('/services/')],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title],
]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<section class="relative isolate overflow-hidden bg-brand-950 text-white">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700"></div>
    <div class="shape-grid absolute inset-0 -z-10 opacity-40"></div>
    @if($service->country)<span class="fi fi-{{ strtolower($service->country->iso2) }} absolute -right-10 top-1/2 -z-10 hidden -translate-y-1/2 rotate-6 rounded-3xl opacity-30 shadow-2xl lg:block" style="width:26rem;height:19.5rem;background-size:cover"></span>@endif
    <div class="container-cc py-14 sm:py-20">
        <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs text-brand-100"><a href="/" class="hover:text-white">Homepage</a><span>&raquo;</span><a href="/services/" class="hover:text-white">Services</a><span>&raquo;</span><span class="font-semibold text-white">{{ $service->title }}</span></nav>
        <div class="flex flex-wrap items-center gap-3">
            @if($service->country)<span class="inline-flex items-center gap-2 rounded-full bg-white/10 py-1 pl-1 pr-4 text-sm font-semibold ring-1 ring-white/20"><x-flag :iso="$service->country->iso2" :size="28" /> {{ $service->country->name }}</span>@endif
            @if($service->type)<span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold ring-1 ring-white/20"><x-icon :name="$service->type->icon ?? 'file-text'" class="h-4 w-4 text-accent" />{{ $service->type->name }}</span>@endif
        </div>
        <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight !text-white sm:text-5xl">{{ $service->title }}</h1>
        <div class="mt-6 flex flex-wrap gap-x-8 gap-y-3 text-sm text-brand-100">
            <span class="inline-flex items-center gap-2"><x-icon name="award" class="h-5 w-5 text-accent" /> Money back guarantee</span>
            @if($service->turnaround)<span class="inline-flex items-center gap-2"><x-icon name="clock" class="h-5 w-5 text-accent" /> {{ $service->turnaround }}</span>@endif
            <span class="inline-flex items-center gap-2"><x-icon name="lock" class="h-5 w-5 text-accent" /> Secure online uploads</span>
        </div>
    </div>
    <svg class="absolute bottom-0 left-0 w-full text-white" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true" style="height:28px"><path fill="currentColor" d="M0 40V18C240 0 480 0 720 14s480 14 720 0v26z"/></svg>
</section>

<section class="py-12">
    <div class="container-cc grid gap-10 lg:grid-cols-3">
        <article class="space-y-8 lg:col-span-2">
            <div class="card p-6 sm:p-9">
                @if($service->short_description)<p class="mb-5 text-lg leading-relaxed text-navy">{!! strip_tags($service->short_description) !!}</p>@endif
                <div class="prose-cc prose-check">{!! \App\Support\Media::html($service->description) !!}</div>
            </div>

            @if($service->requirements->count())
                <div class="card p-6 sm:p-8">
                    <h2 class="flex items-center gap-3 text-xl font-extrabold"><span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="list-check" /></span> What you will need</h2>
                    <ul class="mt-5 space-y-3">
                        @foreach($service->requirements as $r)
                            <li class="flex gap-3 rounded-xl bg-surface p-4"><x-icon name="file-check" class="mt-0.5 h-5 w-5 shrink-0 text-brand-700" />
                                <span><span class="font-semibold text-navy">{{ $r->label }}</span>@unless($r->is_required) <span class="chip ml-1">optional</span>@endunless
                                @if($r->help)<span class="block text-sm">{{ $r->help }}</span>@endif</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-4 text-sm">Upload these when you apply, or add them later from your account.</p>
                </div>
            @endif

            <div class="card p-6 sm:p-8">
                <h2 class="text-xl font-extrabold">How it works</h2>
                <ol class="mt-6 grid gap-5 sm:grid-cols-4">
                    @foreach([['user', 'Apply online'], ['upload', 'Upload documents'], ['shield-check', 'We submit for you'], ['package', 'Receive your certificate']] as $i => [$icon, $label])
                        <li class="text-center"><span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-500/25"><x-icon :name="$icon" class="h-6 w-6" /></span><p class="mt-3 text-sm font-semibold text-navy">{{ $i + 1 }}. {{ $label }}</p></li>
                    @endforeach
                </ol>
            </div>

            @if($faqs->count())<div><h2 class="mb-4 text-xl font-extrabold">Common questions</h2><x-faq-list :faqs="$faqs" /></div>@endif
        </article>

        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-brand-700 to-brand-500 p-6 text-white">
                    <p class="text-sm text-brand-100">Price</p>
                    <p class="font-display text-4xl font-extrabold">{{ $price }}</p>
                    @if($service->turnaround)<p class="mt-2 flex items-center gap-2 text-sm"><x-icon name="clock" class="h-4 w-4" /> {{ $service->turnaround }}</p>@endif
                </div>
                <div class="space-y-3 p-6">
                    <a href="/apply?service={{ $service->slug }}" class="btn btn-accent w-full py-3.5 text-base shadow-md shadow-accent/30">Apply now <x-icon name="arrow-right" class="h-5 w-5" /></a>
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-outline w-full"><x-icon name="message-circle" class="h-4 w-4" /> Ask on WhatsApp</a>
                    <a href="{{ \App\Models\Setting::telLink($s('phone_primary')) }}" class="btn btn-ghost w-full"><x-icon name="phone" class="h-4 w-4" /> {{ $s('phone_primary') }}</a>
                    <ul class="space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-green-600" /> Track progress online</li>
                        <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-green-600" /> Secure document uploads</li>
                        <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-green-600" /> Money back guarantee</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</section>

@if($related->count())
<section class="bg-surface py-14"><div class="container-cc"><h2 class="mb-6 text-2xl font-extrabold">Related services</h2>
    <div class="grid gap-5 md:grid-cols-3">@foreach($related as $r)<x-service-card :service="$r" />@endforeach</div></div></section>
@endif
<x-cta-band eyebrow="Ready when you are" title="Start your application today" text="Create an account, upload your documents and follow every step online." label="Apply now" url="/apply?service={{ $service->slug }}" label2="Contact us" url2="/contact-us/" />
@endsection

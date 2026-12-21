@extends('site.layout')

@section('content')
<x-hero :title="$page->title" :tagline="$page->tagline" :image="$page->hero_url" />

<section class="py-12">
    <div class="container-cc">
        @if(trim(strip_tags((string) $page->content)) !== '')<div class="prose-cc mb-8 max-w-3xl">{!! \App\Support\Media::html($page->content) !!}</div>@endif

        <div class="grid gap-8 lg:grid-cols-[18.5rem_1fr]">
            {{-- Filters --}}
            <aside id="filters" class="hidden space-y-5 lg:sticky lg:top-28 lg:block lg:self-start" aria-label="Filter services">
                <div class="card p-5">
                    <div class="mb-4 flex items-center justify-between">
                        <p class="flex items-center gap-2 font-display font-bold text-navy"><x-icon name="filter" class="h-4 w-4 text-brand-600" /> Filters</p>
                        <button type="button" data-clear class="hidden text-xs font-semibold text-brand-700 hover:underline">Clear all</button>
                    </div>

                    <label for="svc-search" class="label">Search</label>
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input id="svc-search" type="search" class="input pl-9" placeholder="Country or service..." autocomplete="off">
                    </div>

                    <fieldset class="mt-6">
                        <legend class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Service type</legend>
                        <label class="filter-opt"><input type="radio" name="type" value="" checked> <x-icon name="list-check" class="h-4 w-4 text-brand-600" /> All services <span class="count">{{ $services->count() }}</span></label>
                        @foreach($types as $type)
                            <label class="filter-opt"><input type="radio" name="type" value="{{ $type->slug }}"> <x-icon :name="$type->icon ?? 'file-text'" class="h-4 w-4 text-brand-600" /> <span>{{ $type->name }}</span> <span class="count">{{ $typeCounts[$type->id] ?? 0 }}</span></label>
                        @endforeach
                    </fieldset>

                    <fieldset class="mt-6">
                        <legend class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Country</legend>
                        @foreach($countries as $c)
                            <label class="filter-opt {{ $loop->index >= 8 ? 'hidden' : '' }}" @if($loop->index >= 8) data-extra-country @endif>
                                <input type="checkbox" name="country" value="{{ strtolower($c->iso2) }}"> <x-flag :iso="$c->iso2" :size="20" /> <span>{{ $c->name }}</span> <span class="count">{{ $countryCounts[$c->id] ?? 0 }}</span>
                            </label>
                        @endforeach
                        @if($countries->count() > 8)<button type="button" data-more-countries class="mt-1 px-2 text-sm font-semibold text-brand-700 hover:underline">Show all {{ $countries->count() }} countries</button>@endif
                    </fieldset>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-800 to-brand-600 p-5 text-white">
                    <div class="shape-grid absolute inset-0 opacity-30"></div>
                    <div class="relative"><x-icon name="headphones" class="h-7 w-7 text-accent" /><p class="mt-2 font-display font-bold">Can't find it?</p><p class="mt-1 text-sm text-brand-100">Tell us what you need and we will help.</p>
                        <a href="/contact-us/" class="btn btn-accent btn-sm mt-3">Contact us</a></div>
                </div>
            </aside>

            {{-- Results --}}
            <div>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <p id="svc-count" class="font-display text-lg font-bold text-navy" aria-live="polite">{{ $services->count() }} services</p>
                    <div class="flex items-center gap-3">
                        <button type="button" data-filter-toggle aria-expanded="false" class="btn btn-outline btn-sm lg:hidden"><x-icon name="filter" class="h-4 w-4" /> Filters</button>
                        <label class="flex items-center gap-2 text-sm"><span class="hidden sm:inline">Sort</span>
                            <select id="svc-sort" class="input w-auto py-2"><option value="">Recommended</option><option value="az">A to Z</option></select></label>
                    </div>
                </div>
                <div id="service-grid" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($services as $service)<x-service-card :service="$service" :order="$loop->index" />@endforeach
                </div>
                <div id="svc-empty" class="mt-6 hidden rounded-2xl border border-dashed border-slate-300 bg-surface p-10 text-center">
                    <x-icon name="search" class="mx-auto h-10 w-10 text-slate-400" />
                    <p class="mt-3 font-display text-lg font-bold text-navy">No services match</p>
                    <p class="mt-1 text-sm">Try fewer filters, or <a class="font-semibold text-brand-700 underline" href="/contact-us/">contact us</a> and we will help.</p>
                    <button type="button" data-clear class="btn btn-outline btn-sm mt-4">Clear filters</button>
                </div>
            </div>
        </div>
    </div>
</section>

<x-cta-band eyebrow="Not sure where to start?" title="Talk to a specialist" text="Tell us which document you need and where you are, and we will guide you." label="Free consultation" url="/contact-us/" label2="Start application" url2="/apply" />
@endsection

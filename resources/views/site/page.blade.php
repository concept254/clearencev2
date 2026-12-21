@extends('site.layout')

@php
    $hasSide = (bool) $page->side_url;
    $crumbs = $page->parent ? [[$page->parent->title, '/' . $page->parent->path . '/']] : [];
@endphp

@section('content')
<x-hero :title="$page->title" :tagline="$hasSide ? null : $page->tagline" :image="$page->hero_url" :crumbs="$crumbs" />

{{-- Explainer video (editable per page) --}}
@if($page->video_url)
<section class="bg-white pb-6 pt-14">
    <div class="container-cc max-w-4xl">
        <x-section-heading eyebrow="Explainer Video" :title="$page->video_title ?: 'Watch the video'" center />
        <div class="reveal mt-10"><x-youtube :url="$page->video_url" :title="$page->video_title ?: $page->title" /></div>
    </div>
</section>
@endif

<section class="{{ $hasSide ? 'bg-surface' : '' }} py-16">
    <div class="container-cc">
        @if($hasSide)
            <div class="grid items-start gap-12 lg:grid-cols-12">
                <div class="reveal relative lg:sticky lg:top-28 lg:col-span-5">
                    <div class="absolute -bottom-4 -left-4 h-full w-full rounded-3xl border-2 border-accent/60"></div>
                    <img src="{{ $page->side_url }}" alt="{{ $page->title }}" loading="lazy" class="relative aspect-[3/4] w-full rounded-3xl object-cover shadow-2xl">
                    <div class="absolute -right-3 top-8 hidden rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-200 sm:block">
                        <p class="flex items-center gap-2 font-display text-sm font-extrabold text-navy"><x-icon name="shield-check" class="h-5 w-5 text-brand-600" /> Trusted service</p>
                        <p class="mt-0.5 text-xs">Offices in Johannesburg &amp; Harare</p>
                    </div>
                </div>
                <div class="reveal lg:col-span-7" style="--d:100ms">
                    <p class="mb-2 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-brand-600"><span class="h-px w-6 bg-brand-500"></span>{{ $page->title }}</p>
                    <h2 class="text-3xl font-extrabold sm:text-4xl">{{ $page->tagline ?: $page->title }}</h2>
                    <div class="prose-cc prose-check mt-6" data-prose>{!! \App\Support\Media::html($page->content) !!}</div>
                    <div class="mt-8 flex flex-wrap gap-3"><a href="/apply" class="btn btn-primary px-6 py-3">Start your application</a><a href="/contact-us/" class="btn btn-outline px-6 py-3">Talk to us</a></div>
                </div>
            </div>
        @else
            <div class="grid gap-10 lg:grid-cols-12">
                <article class="lg:col-span-8">
                    <div class="prose-cc prose-check card p-6 sm:p-10" data-prose>{!! \App\Support\Media::html($page->content) !!}</div>
                </article>
                <div class="lg:col-span-4"><x-page-sidebar /></div>
            </div>
        @endif
    </div>
</section>

{{-- Extra sections --}}
@if($team->count())
<section class="py-20">
    <div class="container-cc">
        <x-section-heading eyebrow="Team" title="Meet the team" center />
        <div class="mx-auto mt-12 grid max-w-5xl gap-8 sm:grid-cols-2">
            @foreach($team as $m)
                <article class="reveal group overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200 transition hover:-translate-y-1" style="--d: {{ $loop->index * 100 }}ms">
                    @if($m->image_url)<div class="overflow-hidden"><img src="{{ $m->image_url }}" alt="{{ $m->name }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105"></div>@endif
                    <div class="p-7 text-center">
                        <h3 class="font-display text-xl font-extrabold">{{ $m->name }}</h3>
                        <p class="mt-1 text-xs font-bold uppercase tracking-[.18em] text-brand-600">{{ $m->position }}</p>
                        <p class="mt-4 text-sm leading-relaxed">{{ $m->intro }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($extraDownloads->count())
<section class="bg-surface py-16"><div class="container-cc">
    <x-section-heading eyebrow="Downloads" title="Forms you may need" />
    <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($extraDownloads as $d)<a href="/download/{{ $d->slug }}/" class="reveal card flex items-center gap-3 p-4 text-sm font-semibold text-navy transition hover:border-brand-300 hover:shadow-md"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="file-text" class="h-6 w-6" /></span>{{ $d->title }}</a>@endforeach
    </div>
</div></section>
@endif

@if($showCta)
<x-cta-band :eyebrow="$s('page_cta_eyebrow')" :title="$s('page_cta_title')" :text="$s('page_cta_text')" :label="$s('page_cta_label', 'Apply now')" :url="$s('page_cta_url', '/apply')" label2="Contact us" url2="/contact-us/" />
@endif

@if($extraFaqs->count())
<section class="py-20"><div class="container-cc max-w-4xl">
    <x-section-heading eyebrow="FAQ" title="Questions people ask" center />
    <div class="mt-10"><x-faq-list :faqs="$extraFaqs" /></div>
    <p class="mt-6 text-center"><a href="/faqs/" class="font-semibold text-brand-700 hover:underline">See all FAQs &rarr;</a></p>
</div></section>
@endif

@if($extraTestimonials->count())<x-testimonials-section :testimonials="$extraTestimonials" />@endif
@endsection

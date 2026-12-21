@extends('site.layout')

@section('content')
<x-hero :title="$page->title" :tagline="$page->tagline" :image="$page->hero_url" />

@if(trim(strip_tags((string) $page->content)) !== '' || $page->side_url)
<section class="bg-surface py-16">
    <div class="container-cc grid items-center gap-12 lg:grid-cols-12">
        @if($page->side_url)<div class="reveal relative lg:col-span-5"><div class="absolute -bottom-4 -left-4 h-full w-full rounded-3xl border-2 border-accent/60"></div><img src="{{ $page->side_url }}" alt="Happy client" loading="lazy" class="relative aspect-[4/3] w-full rounded-3xl object-cover shadow-2xl"></div>@endif
        <div class="reveal lg:{{ $page->side_url ? 'col-span-7' : 'col-span-12' }}" style="--d:100ms">
            <p class="mb-2 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-brand-600"><span class="h-px w-6 bg-brand-500"></span>{{ $page->title }}</p>
            <h2 class="text-3xl font-extrabold sm:text-4xl">{{ $page->tagline ?: 'Happy Clients & Feedbacks' }}</h2>
            <div class="prose-cc mt-5">{!! \App\Support\Media::html($page->content) !!}</div>
        </div>
    </div>
</section>
@endif

<x-testimonials-section :testimonials="$testimonials" />
<x-cta-band :eyebrow="$s('page_cta_eyebrow')" :title="$s('page_cta_title')" :text="$s('page_cta_text')" :label="$s('page_cta_label', 'Apply now')" :url="$s('page_cta_url', '/apply')" />
@endsection

@props(['title', 'crumbs' => [], 'subtitle' => null, 'tagline' => null, 'image' => null])
<section class="relative isolate overflow-hidden bg-brand-950 text-white">
    @if($image)<img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" fetchpriority="high">@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-950/95 via-brand-900/85 to-brand-700/60"></div>
    <div class="shape-grid absolute inset-0 -z-10 opacity-40"></div>
    <div class="absolute -bottom-24 -right-16 -z-10 h-72 w-72 rounded-full bg-accent/20 blur-3xl"></div>
    <div class="container-cc py-14 sm:py-20">
        <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs text-brand-100" aria-label="Breadcrumb">
            <a href="/" class="hover:text-white">Homepage</a>
            @foreach($crumbs as [$label, $url])<span>&raquo;</span><a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>@endforeach
            <span>&raquo;</span><span class="font-semibold text-white">{{ $title }}</span>
        </nav>
        @if($tagline)<p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-accent">{{ $tagline }}</p>@endif
        <h1 class="max-w-3xl text-4xl font-extrabold leading-tight !text-white sm:text-5xl">{{ $title }}</h1>
        @if($subtitle)<p class="mt-4 max-w-2xl text-lg text-brand-100">{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
    <svg class="absolute bottom-0 left-0 w-full text-white" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true" style="height:28px"><path fill="currentColor" d="M0 40V18C240 0 480 0 720 14s480 14 720 0v26z"/></svg>
</section>

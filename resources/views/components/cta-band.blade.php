@props(['eyebrow' => null, 'title', 'text' => null, 'label', 'url', 'label2' => null, 'url2' => null, 'image' => null])
<section class="relative isolate overflow-hidden bg-brand-700 py-16 text-white">
    @if($image)<img src="{{ $image }}" alt="" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover">@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-800/95 via-brand-700/90 to-brand-500/80"></div>
    <div class="shape-grid absolute inset-0 -z-10 opacity-30"></div>
    <div class="container-cc grid items-center gap-8 lg:grid-cols-[1fr_auto]">
        <div class="reveal max-w-3xl">
            @if($eyebrow)<p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-accent">{{ $eyebrow }}</p>@endif
            <h2 class="text-3xl font-extrabold leading-tight !text-white sm:text-4xl">{{ $title }}</h2>
            @if($text)<p class="mt-4 text-brand-100">{{ $text }}</p>@endif
        </div>
        <div class="reveal flex flex-wrap gap-3" style="--d:120ms">
            <a href="{{ $url }}" class="btn btn-accent px-7 py-3.5 text-base">{{ $label }} <x-icon name="arrow-right" class="h-5 w-5" /></a>
            @if($label2)<a href="{{ $url2 }}" class="btn border border-white/40 px-7 py-3.5 text-base text-white hover:bg-white/10">{{ $label2 }}</a>@endif
        </div>
    </div>
</section>

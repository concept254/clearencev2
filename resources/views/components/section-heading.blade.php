@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false, 'light' => false])
<div {{ $attributes->merge(['class' => 'reveal ' . ($center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl')]) }}>
    @if($eyebrow)<p class="mb-2 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] {{ $light ? 'text-accent' : 'text-brand-600' }}"><span class="h-px w-6 {{ $light ? 'bg-accent' : 'bg-brand-500' }}"></span>{{ $eyebrow }}</p>@endif
    <h2 class="text-3xl font-extrabold leading-tight sm:text-4xl {{ $light ? '!text-white' : '' }}">{{ $title }}</h2>
    @if($text)<p class="mt-3 text-lg {{ $light ? 'text-brand-100' : '' }}">{{ $text }}</p>@endif
</div>

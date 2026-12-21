@php
    $seo = $seo ?? [];
    $siteName = $s('site_name', 'Clearance Central');
    $title = $seo['title'] ?? $siteName;
    $canonical = $seo['canonical'] ?? (rtrim(url()->current(), '/') . '/');
    $logo = \App\Support\Media::url($s('logo')) ?: '/images/logo.webp';
    $phone = $s('phone_primary');
    $phone2 = $s('phone_secondary');
    $email = $s('email');
    $wa = 'https://wa.me/' . preg_replace('/\D+/', '', (string) $s('whatsapp_number'));
    $socials = collect(['facebook', 'twitter', 'instagram', 'linkedin', 'youtube'])->mapWithKeys(fn ($k) => [$k => $s($k)])->filter();
    $menu = fn ($m) => \App\Models\MenuItem::menu($m)->get();
    $me = auth()->user();
    $isActive = fn ($url) => $url === '/' ? request()->path() === '/' : request()->is(trim($url, '/') . '*');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @if(!empty($seo['description']))<meta name="description" content="{{ $seo['description'] }}">@endif
    <link rel="canonical" href="{{ $canonical }}">
    @if(!empty($seo['noindex']))<meta name="robots" content="noindex,follow">@else<meta name="robots" content="index,follow,max-image-preview:large">@endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $title }}">
    @if(!empty($seo['description']))<meta property="og:description" content="{{ $seo['description'] }}">@endif
    <meta property="og:url" content="{{ $canonical }}">
    @php($og = $seo['og_image'] ?? null)
    @if($og)<meta property="og:image" content="{{ \Illuminate\Support\Str::startsWith($og, 'http') ? $og : url($og) }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#156a94">
    <link rel="icon" href="/images/logo.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/site.js'])
    @stack('head')
    @if($gtm = $s('gtm_id'))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
    @endif
</head>
<body class="flex min-h-screen flex-col pb-16 sm:pb-0">
@if($gtm ?? false)<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Skip to content</a>

{{-- Top bar --}}
<div class="bg-brand-700 text-xs text-white">
    <div class="container-cc flex items-center justify-between gap-4 py-2">
        <p class="flex min-w-0 flex-wrap items-center gap-x-4 gap-y-1">
            <span class="inline-flex items-center gap-1.5"><x-icon name="phone" class="h-3.5 w-3.5 text-accent" />
                <a class="font-semibold hover:underline" href="{{ \App\Models\Setting::telLink($phone) }}">{{ $phone }}</a>
                @if($phone2)<span class="hidden sm:inline">/ <a class="font-semibold hover:underline" href="{{ \App\Models\Setting::telLink($phone2) }}">{{ $phone2 }}</a></span>@endif</span>
            <span class="hidden items-center gap-1.5 md:inline-flex"><x-icon name="mail" class="h-3.5 w-3.5 text-accent" /><a class="font-semibold hover:underline" href="mailto:{{ $email }}">{{ $email }}</a></span>
        </p>
        <div class="flex items-center gap-4">
            <span class="hidden items-center gap-3 sm:flex">
                @foreach($socials as $name => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}" class="opacity-80 transition hover:text-accent hover:opacity-100"><x-icon :name="$name" class="h-4 w-4" /></a>
                @endforeach
            </span>
            @if($me?->isAdmin())<a href="/admin" class="inline-flex items-center gap-1 rounded-full bg-accent px-3 py-1 font-bold text-navy hover:bg-accent-600"><x-icon name="shield-check" class="h-3.5 w-3.5" /> Admin</a>@endif
            <a href="{{ $me ? '/portal' : '/login' }}" class="inline-flex items-center gap-1.5 font-semibold hover:underline"><x-icon name="user" class="h-3.5 w-3.5" /> {{ $me ? 'My account' : 'Sign in' }}</a>
        </div>
    </div>
</div>

{{-- Header --}}
<header class="site-header sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="container-cc flex items-center justify-between gap-4 py-2.5">
        <a href="/" class="shrink-0" aria-label="{{ $siteName }} home"><img src="{{ $logo }}" alt="{{ $siteName }}" class="h-14 w-auto"></a>
        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Main">
            @foreach($menu('header') as $item)
                <a href="{{ $item->url }}" @if($item->new_tab) target="_blank" rel="noopener" @endif
                   class="relative rounded-lg px-3.5 py-2 text-sm font-semibold transition hover:text-brand-700 {{ $isActive($item->url) ? 'text-brand-700 after:absolute after:inset-x-3.5 after:-bottom-0.5 after:h-0.5 after:rounded after:bg-accent' : 'text-navy' }}">{{ $item->label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-2">
            <a href="/apply" class="btn btn-accent hidden shadow-md shadow-accent/30 sm:inline-flex">Start application <x-icon name="arrow-right" class="h-4 w-4" /></a>
            <button id="menu-toggle" type="button" class="grid h-10 w-10 place-items-center rounded-lg text-navy hover:bg-brand-50 lg:hidden" aria-label="Open menu" aria-expanded="false"><x-icon name="menu" class="h-6 w-6" /></button>
        </div>
    </div>
    <nav id="mobile-menu" class="hidden border-t border-slate-100 bg-white lg:hidden" aria-label="Mobile">
        <div class="container-cc grid gap-1 py-3">
            @foreach($menu('header') as $item)<a href="{{ $item->url }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-navy hover:bg-brand-50">{{ $item->label }}</a>@endforeach
            @if($me?->isAdmin())<a href="/admin" class="rounded-lg bg-accent/20 px-3 py-2.5 text-sm font-bold text-navy">Admin dashboard</a>@endif
            <a href="{{ $me ? '/portal' : '/login' }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-navy hover:bg-brand-50">{{ $me ? 'My account' : 'Sign in / Register' }}</a>
        </div>
    </nav>
</header>

<main id="main" class="flex-1">
    @if(session('success'))<div class="bg-green-50 text-green-800"><div class="container-cc py-3 text-sm font-medium">{{ session('success') }}</div></div>@endif
    @yield('content')
</main>

<x-newsletter />

{{-- Footer --}}
<footer class="relative overflow-hidden bg-brand-950 pt-28 text-slate-300">
    <div class="shape-grid absolute inset-0 opacity-20"></div>
    <div class="container-cc relative grid gap-10 pb-12 md:grid-cols-12">
        <div class="md:col-span-4">
            <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-16 w-auto rounded-xl bg-white p-2">
            <p class="mt-5 text-sm leading-relaxed">{{ $s('footer_about') }}</p>
            <a href="/about-us/" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-accent hover:underline">Read more <x-icon name="arrow-right" class="h-4 w-4" /></a>
            <div class="mt-6 flex items-center gap-2.5">
                @foreach($socials as $name => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 transition hover:bg-accent hover:text-navy"><x-icon :name="$name" class="h-[18px] w-[18px]" /></a>
                @endforeach
            </div>
        </div>
        @foreach([['footer_pcc', "PCC's"], ['footer_about', 'About'], ['footer_sa', 'SA Services']] as [$m, $heading])
            <div class="md:col-span-2">
                <h2 class="font-display text-sm font-bold uppercase tracking-wider text-white">{{ $heading }}</h2>
                <ul class="mt-5 space-y-2.5 text-sm">@foreach($menu($m) as $item)<li><a class="transition hover:text-white hover:underline" href="{{ $item->url }}">{{ $item->label }}</a></li>@endforeach</ul>
            </div>
        @endforeach
        <div class="md:col-span-2">
            <h2 class="font-display text-sm font-bold uppercase tracking-wider text-white">Contact</h2>
            <ul class="mt-5 space-y-3 text-sm">
                <li class="flex gap-2"><x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-accent" /><a class="hover:text-white" href="{{ \App\Models\Setting::telLink($phone) }}">{{ $phone }}</a></li>
                @if($phone2)<li class="flex gap-2"><x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-accent" /><a class="hover:text-white" href="{{ \App\Models\Setting::telLink($phone2) }}">{{ $phone2 }}</a></li>@endif
                <li class="flex gap-2"><x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-accent" /><a class="break-all hover:text-white" href="mailto:{{ $email }}">{{ $email }}</a></li>
                <li class="flex gap-2"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent" /><span>Johannesburg &amp; Harare</span></li>
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="container-cc flex flex-col items-center justify-between gap-3 py-5 text-xs sm:flex-row">
            <p>{{ $s('copyright') }}</p>
            <ul class="flex gap-5">@foreach($menu('footer_legal') as $item)<li><a class="hover:text-white" href="{{ $item->url }}">{{ $item->label }}</a></li>@endforeach</ul>
        </div>
    </div>
</footer>

<a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
   class="fixed bottom-20 right-4 z-40 grid h-14 w-14 place-items-center rounded-full bg-green-600 text-white shadow-xl shadow-green-900/30 transition hover:scale-105 hover:bg-green-700 sm:bottom-6"><x-icon name="message-circle" class="h-7 w-7" /></a>
<button id="to-top" type="button" aria-label="Back to top" class="pointer-events-none fixed bottom-36 right-5 z-30 grid h-10 w-10 place-items-center rounded-full bg-navy text-white opacity-0 shadow-lg transition hover:bg-brand-700 sm:bottom-24"><x-icon name="arrow-up" class="h-5 w-5" /></button>
<div class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-2 gap-2 border-t border-slate-200 bg-white p-2.5 sm:hidden">
    <a href="{{ \App\Models\Setting::telLink($phone) }}" class="btn btn-outline"><x-icon name="phone" class="h-4 w-4" /> Call</a>
    <a href="/apply" class="btn btn-accent">Start application</a>
</div>
@stack('scripts')
</body>
</html>

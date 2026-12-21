@extends('site.layout')

@section('content')
<x-hero :title="$page->title" :tagline="$page->tagline" :image="$page->hero_url" />

<section class="py-14">
    <div class="container-cc">
        @if(trim(strip_tags((string) $page->content)) !== '')<div class="prose-cc mb-8 max-w-3xl">{!! \App\Support\Media::html($page->content) !!}</div>@endif

        {{-- quick contact cards --}}
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach([
                ['phone', 'Call us', $s('phone_primary') . ($s('phone_secondary') ? ' / ' . $s('phone_secondary') : ''), \App\Models\Setting::telLink($s('phone_primary'))],
                ['mail', 'Email us', $s('email'), 'mailto:' . $s('email')],
                ['message-circle', 'WhatsApp', 'Chat with our team', 'https://wa.me/' . preg_replace('/\D+/', '', (string) $s('whatsapp_number'))],
            ] as $i => [$icon, $label, $value, $href])
                <a href="{{ $href }}" class="reveal card group flex items-center gap-4 p-5 transition hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg" style="--d: {{ $i * 80 }}ms">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <span class="min-w-0"><span class="block text-xs font-bold uppercase tracking-wider text-slate-500">{{ $label }}</span><span class="block truncate font-display font-bold text-navy">{{ $value }}</span></span>
                </a>
            @endforeach
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-12">
            {{-- Branch selector + details --}}
            <div class="lg:col-span-5">
                <div class="card overflow-hidden">
                    <p class="border-b border-slate-100 px-6 py-4 font-display font-bold text-navy">Our branches</p>
                    <div class="flex flex-wrap gap-2 p-4" role="tablist">
                        @foreach($branches as $b)
                            <button type="button" role="tab" data-branch-tab="{{ $b->id }}" class="branch-tab inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-sm font-semibold">
                                @if($b->country_code)<x-flag :iso="$b->country_code" :size="20" />@endif {{ $b->name }}
                            </button>
                        @endforeach
                    </div>
                    @foreach($branches as $b)
                        <div data-branch-panel="{{ $b->id }}" class="hidden border-t border-slate-100 p-6" role="tabpanel">
                            <h2 class="flex items-center gap-3 text-xl font-extrabold">@if($b->country_code)<x-flag :iso="$b->country_code" :size="32" />@endif {{ $b->name }}</h2>
                            <dl class="mt-5 space-y-4 text-sm">
                                @if($b->regional_manager)<div class="flex gap-3"><x-icon name="user" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Regional manager</dt><dd>{{ $b->regional_manager }}</dd></div></div>@endif
                                @if($b->email)<div class="flex gap-3"><x-icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Email</dt><dd><a class="text-brand-700 hover:underline" href="mailto:{{ $b->email }}">{{ $b->email }}</a></dd></div></div>@endif
                                @if($b->phone)<div class="flex gap-3"><x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Phone</dt><dd>@foreach(array_filter(array_map('trim', explode('/', $b->phone))) as $n)<a class="text-brand-700 hover:underline" href="{{ \App\Models\Setting::telLink($n) }}">{{ $n }}</a>@if(!$loop->last) / @endif @endforeach</dd></div></div>@endif
                                @if($b->fax)<div class="flex gap-3"><x-icon name="file-text" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Fax</dt><dd>{{ $b->fax }}</dd></div></div>@endif
                                @if($b->physical_address)<div class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Address</dt><dd>{!! nl2br(e($b->physical_address)) !!}</dd></div></div>@endif
                                @if($b->postal_address && $b->postal_address !== $b->physical_address)<div class="flex gap-3"><x-icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" /><div><dt class="font-bold text-navy">Postal</dt><dd>{!! nl2br(e($b->postal_address)) !!}</dd></div></div>@endif
                            </dl>
                            <a href="{{ $b->directions_url }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm mt-5"><x-icon name="map" class="h-4 w-4" /> Get directions</a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Map + form --}}
            <div class="space-y-8 lg:col-span-7">
                <div class="card overflow-hidden">
                    <p class="flex items-center gap-2 border-b border-slate-100 px-6 py-4 font-display font-bold text-navy"><x-icon name="map-pin" class="h-5 w-5 text-brand-600" /> Location</p>
                    @foreach($branches as $b)
                        <div data-branch-panel="{{ $b->id }}" class="hidden">
                            <iframe data-src="{{ $b->map_url }}" title="Map: {{ $b->name }}" class="h-80 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        </div>
                    @endforeach
                </div>

                <form method="post" action="/contact-us" class="card relative space-y-4 p-6 sm:p-8">
                    @csrf
                    <h2 class="flex items-center gap-3 text-xl font-extrabold"><span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="send" /></span> Enquire</h2>
                    <p class="text-sm">For more information or specific requests, send us a message.</p>
                    @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">Please check the highlighted fields.</div>@endif
                    <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach([['name', 'Your name', 'text', true], ['email', 'Your email', 'email', true], ['location', 'Location', 'text', false], ['phone', 'Phone number', 'tel', false]] as [$f, $label, $type, $req])
                            <div><label class="label" for="c-{{ $f }}">{{ $label }}@if($req) <span class="text-red-600">*</span>@endif</label>
                                <input id="c-{{ $f }}" name="{{ $f }}" type="{{ $type }}" value="{{ old($f) }}" @required($req) class="input {{ $errors->has($f) ? 'input-error' : '' }}">
                                @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                        @endforeach
                    </div>
                    <div><label class="label" for="c-subject">Subject</label><input id="c-subject" name="subject" value="{{ old('subject') }}" class="input"></div>
                    <div><label class="label" for="c-message">Your message <span class="text-red-600">*</span></label>
                        <textarea id="c-message" name="message" rows="5" required class="input {{ $errors->has('message') ? 'input-error' : '' }}">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <button class="btn btn-primary w-full py-3.5 text-base">Send message <x-icon name="send" class="h-4 w-4" /></button>
                    <p class="text-center text-xs">Want to apply? <a href="/apply" class="font-semibold text-brand-700 hover:underline">Start an application</a> and track it online.</p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

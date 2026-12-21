@props(['toc' => true])
<aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
    @if($toc)
        <div data-toc-wrap class="card p-5">
            <p class="mb-3 flex items-center gap-2 font-display text-sm font-bold text-navy"><x-icon name="list-check" class="h-4 w-4 text-brand-600" /> On this page</p>
            <nav data-toc class="toc space-y-0.5" aria-label="On this page"></nav>
        </div>
    @endif
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-800 to-brand-600 p-6 text-white shadow-lg">
        <div class="shape-grid absolute inset-0 opacity-30"></div>
        <div class="relative">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/15"><x-icon name="headphones" class="h-6 w-6" /></span>
            <h3 class="mt-4 text-lg font-bold !text-white">Need help?</h3>
            <p class="mt-1 text-sm text-brand-100">Talk to our team about your document requirements.</p>
            <a href="{{ \App\Models\Setting::telLink($s('phone_primary')) }}" class="mt-4 flex items-center gap-2 text-sm font-semibold hover:underline"><x-icon name="phone" class="h-4 w-4" /> {{ $s('phone_primary') }}</a>
            <a href="mailto:{{ $s('email') }}" class="mt-2 flex items-center gap-2 text-sm font-semibold hover:underline"><x-icon name="mail" class="h-4 w-4" /> {{ $s('email') }}</a>
            <a href="/apply" class="btn btn-accent mt-5 w-full">Start application</a>
        </div>
    </div>
    <div class="card p-5">
        <p class="mb-3 font-display text-sm font-bold text-navy">Quick links</p>
        <ul class="space-y-1 text-sm">
            @foreach(\App\Models\MenuItem::menu('header')->get() as $item)
                <li><a href="{{ $item->url }}" class="flex items-center justify-between rounded-lg px-2.5 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700">{{ $item->label }} <x-icon name="chevron-right" class="h-4 w-4 opacity-50" /></a></li>
            @endforeach
        </ul>
    </div>
</aside>

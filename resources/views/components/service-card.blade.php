@props(['service', 'order' => 0])
@php($excerpt = \Illuminate\Support\Str::limit(trim(strip_tags((string) $service->short_description)), 100))
<a href="/product/{{ $service->slug }}/"
   class="svc-card group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl"
   data-title="{{ \Illuminate\Support\Str::lower($service->title . ' ' . $service->country?->name . ' ' . $service->type?->name) }}"
   data-type="{{ $service->type?->slug }}" data-country="{{ strtolower($service->country?->iso2 ?? '') }}" data-order="{{ $order }}">
    <div class="flex items-start gap-4">
        @if($service->country)
            <x-flag :iso="$service->country->iso2" :size="46" class="transition group-hover:scale-105" />
        @else
            <span class="grid h-[46px] w-[46px] shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white"><x-icon :name="$service->type?->icon ?? 'file-text'" class="h-6 w-6" /></span>
        @endif
        <div class="min-w-0">
            <h3 class="font-display text-base font-bold leading-snug text-navy group-hover:text-brand-700">{{ $service->title }}</h3>
            @if($service->type)<span class="mt-1.5 inline-flex items-center gap-1 text-xs font-medium text-brand-700"><x-icon :name="$service->type->icon ?? 'file-text'" class="h-3.5 w-3.5" />{{ $service->type->name }}</span>@endif
        </div>
    </div>
    @if($excerpt)<p class="mt-3 flex-1 text-sm leading-relaxed">{{ $excerpt }}</p>@else<div class="flex-1"></div>@endif
    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-sm">
        <span class="font-semibold text-navy">{{ $service->price ? 'R ' . number_format($service->price, 0, '.', ' ') : ($service->price_note ?: 'Request a quote') }}</span>
        <span class="inline-flex items-center gap-1 font-semibold text-brand-700">View <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
    </div>
</a>

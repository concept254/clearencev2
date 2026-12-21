@props(['faqs'])
<div class="space-y-3">
    @foreach($faqs as $faq)
        <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition open:border-brand-300 open:shadow-md">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-navy">
                <span class="flex items-center gap-3"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="info" class="h-4 w-4" /></span>{{ $faq->question }}</span>
                <x-icon name="chevron-down" class="h-5 w-5 shrink-0 text-brand-700 transition group-open:rotate-180" />
            </summary>
            <div class="prose-cc mt-4 border-t border-slate-100 pt-4 text-sm">{!! \App\Support\Media::html($faq->answer) !!}</div>
        </details>
    @endforeach
</div>

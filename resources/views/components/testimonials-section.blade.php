@props(['testimonials', 'withVideo' => true, 'eyebrow' => null, 'title' => null])
<section class="relative overflow-hidden bg-surface py-20">
    <div class="shape-grid-dark absolute inset-0 opacity-60"></div>
    <div class="container-cc relative">
        <x-section-heading :eyebrow="$eyebrow ?? $s('testimonials_eyebrow', 'Testimonies')" :title="$title ?? $s('testimonials_title', 'Happy Clients & Feedbacks')" center />

        @if($withVideo && $s('home_video_url'))
            <div class="reveal mx-auto mt-10 max-w-4xl"><x-youtube :url="$s('home_video_url')" :title="$s('home_video_title', 'Clearance Central Testimonials')" /></div>
        @endif

        <div class="mt-12" data-carousel>
            <div class="carousel-track" data-track>
                @foreach($testimonials as $t)
                    <figure class="card relative flex flex-col p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <x-icon name="quote" class="absolute right-6 top-6 h-10 w-10 text-brand-100" />
                        <div class="flex gap-0.5 text-accent">@for($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4 fill-current" />@endfor</div>
                        <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-slate-600">{{ $t->message }}</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-4">
                            @if($t->image_url)<img src="{{ $t->image_url }}" alt="{{ $t->name }}" loading="lazy" class="h-12 w-12 rounded-full object-cover ring-2 ring-brand-100">
                            @else<span class="grid h-12 w-12 place-items-center rounded-full bg-brand-100 font-display text-lg font-bold text-brand-700">{{ mb_substr($t->name, 0, 1) }}</span>@endif
                            <span><strong class="block font-display text-navy">{{ $t->name }}</strong><span class="text-xs">{{ $t->position }}</span></span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="mt-2 flex items-center justify-center gap-4">
                <button type="button" data-prev class="grid h-10 w-10 place-items-center rounded-full border border-slate-300 bg-white text-navy hover:bg-brand-700 hover:text-white" aria-label="Previous"><x-icon name="chevron-left" /></button>
                <div data-dots class="flex items-center gap-2"></div>
                <button type="button" data-next class="grid h-10 w-10 place-items-center rounded-full border border-slate-300 bg-white text-navy hover:bg-brand-700 hover:text-white" aria-label="Next"><x-icon name="chevron-right" /></button>
            </div>
        </div>
    </div>
</section>

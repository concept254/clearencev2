@extends('site.layout')

@section('content')
<x-hero :title="$page->title" :tagline="$page->tagline" :image="$page->hero_url" />
<section class="py-14">
    <div class="container-cc grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            @if(trim(strip_tags((string) $page->content)) !== '')<div class="prose-cc mb-6">{!! \App\Support\Media::html($page->content) !!}</div>@endif
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($downloads as $d)
                    @php($ext = strtoupper(pathinfo((string) parse_url((string) $d->file_url, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'FILE')
                    <div class="reveal card group flex flex-col p-5 transition hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg" style="--d: {{ ($loop->index % 2) * 80 }}ms">
                        <div class="flex items-start gap-4">
                            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white"><x-icon name="file-text" class="h-7 w-7" /></span>
                            <div class="min-w-0"><h2 class="font-display text-base font-bold leading-snug text-navy">{{ $d->title }}</h2><span class="chip mt-1.5">{{ $ext }}</span></div>
                        </div>
                        @if($d->intro)<p class="mt-3 flex-1 text-sm">{{ $d->intro }}</p>@else<div class="flex-1"></div>@endif
                        @if($d->file_url)<a href="{{ $d->file_url }}" class="btn btn-primary btn-sm mt-4 self-start" download><x-icon name="download" class="h-4 w-4" /> Download</a>@endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="lg:col-span-4"><x-page-sidebar :toc="false" /></div>
    </div>
</section>
@endsection

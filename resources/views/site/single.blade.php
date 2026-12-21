@extends('site.layout')

@section('content')
<x-hero :title="$title" :subtitle="$subtitle ?? null" :crumbs="$crumbs ?? []" />
<section class="py-14">
    <div class="container-cc grid gap-10 lg:grid-cols-12">
        <article class="lg:col-span-8">
            <div class="card p-6 sm:p-10">
                @if(!empty($image))<img src="{{ $image }}" alt="{{ $title }}" class="mb-6 max-h-96 w-full rounded-2xl object-cover">@endif
                <div class="prose-cc prose-check" data-prose>{!! \App\Support\Media::html($body ?? '') !!}</div>
                @if(!empty($cta['url']))<a href="{{ $cta['url'] }}" class="btn btn-primary mt-6" download><x-icon name="download" class="h-4 w-4" /> {{ $cta['label'] }}</a>@endif
            </div>
        </article>
        <div class="lg:col-span-4"><x-page-sidebar /></div>
    </div>
</section>
@endsection

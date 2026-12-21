@extends('site.layout')

@section('content')
<x-hero :title="$page->title" :image="$page->hero_url" />
<section class="py-16">
    <div class="container-cc max-w-3xl text-center">
        <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-green-100 text-green-700 ring-8 ring-green-50"><x-icon name="check" class="h-10 w-10" /></span>
        @if(trim(strip_tags((string) $page->content)) !== '')<div class="prose-cc mt-8 text-left">{!! \App\Support\Media::html($page->content) !!}</div>
        @else<h2 class="mt-6 text-2xl font-extrabold">Thank you!</h2><p class="mt-2 text-lg">We have received your message and will be in touch shortly.</p>@endif
        <div class="mt-8 flex flex-wrap justify-center gap-3"><a href="/" class="btn btn-primary">Back to home</a><a href="/services/" class="btn btn-outline">Browse services</a><a href="/apply" class="btn btn-accent">Start application</a></div>
    </div>
</section>
@if(isset($testimonials) && $testimonials->count())<x-testimonials-section :testimonials="$testimonials" :with-video="false" />@endif
@endsection

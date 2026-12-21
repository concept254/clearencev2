@extends('site.layout')

@push('head')
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => [
    '@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags((string) $f->answer))],
])->values()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<x-hero :title="$page->title" :tagline="$page->tagline" :image="$page->hero_url" />
<section class="py-14">
    <div class="container-cc grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            @if(trim(strip_tags((string) $page->content)) !== '')<div class="prose-cc mb-6">{!! \App\Support\Media::html($page->content) !!}</div>@endif
            <x-faq-list :faqs="$faqs" />
        </div>
        <div class="lg:col-span-4"><x-page-sidebar :toc="false" /></div>
    </div>
</section>
<x-cta-band :eyebrow="$s('page_cta_eyebrow')" :title="$s('page_cta_title')" :text="$s('page_cta_text')" :label="$s('page_cta_label', 'Apply now')" :url="$s('page_cta_url', '/apply')" />
@endsection

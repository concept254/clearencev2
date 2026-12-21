@extends('site.layout', ['seo' => ['title' => 'Page not found', 'noindex' => true]])

@section('content')
<section class="relative overflow-hidden py-28 text-center">
    <div class="shape-grid-dark absolute inset-0 opacity-70"></div>
    <div class="container-cc relative max-w-xl">
        <p class="font-display text-8xl font-extrabold text-brand-700">404</p>
        <h1 class="mt-3 text-3xl font-extrabold">We could not find that page</h1>
        <p class="mt-3">The link may be old or mistyped. Try our services or get in touch.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3"><a href="/" class="btn btn-primary">Home</a><a href="/services/" class="btn btn-outline">Services</a><a href="/contact-us/" class="btn btn-ghost">Contact</a></div>
    </div>
</section>
@endsection

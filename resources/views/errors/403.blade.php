@extends('site.layout', ['seo' => ['title' => 'Access denied', 'noindex' => true]])

@section('content')
<section class="relative overflow-hidden py-28 text-center">
    <div class="shape-grid-dark absolute inset-0 opacity-70"></div>
    <div class="container-cc relative max-w-xl">
        <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-amber-100 text-amber-700"><x-icon name="lock" class="h-10 w-10" /></span>
        <h1 class="mt-6 text-3xl font-extrabold">You do not have access to this area</h1>
        <p class="mt-3">@auth Your account ({{ auth()->user()->email }}) is not an administrator. @else Please sign in with an administrator account. @endauth</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3"><a href="/" class="btn btn-primary">Home</a>@auth<a href="/portal" class="btn btn-outline">My account</a>@else<a href="/login" class="btn btn-outline">Sign in</a>@endauth</div>
        <p class="mt-8 text-xs text-slate-500">Site owner? Run <code class="rounded bg-slate-100 px-1.5 py-0.5">php artisan admin:make your@email.com</code> to make an account an administrator.</p>
    </div>
</section>
@endsection

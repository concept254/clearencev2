@props(['url', 'title' => 'Video'])
@php
    preg_match('~(?:v=|youtu\.be/|embed/)([\w-]{11})~', (string) $url, $m);
    $id = $m[1] ?? null;
@endphp
@if($id)
    <div class="yt shadow-2xl ring-1 ring-black/10" data-yt="{{ $id }}" data-title="{{ $title }}" role="button" tabindex="0" aria-label="Play video: {{ $title }}"
         style="background-image:url('https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg')">
        <span class="yt-play"><x-icon name="play" class="ml-1 h-8 w-8" /></span>
        <span class="absolute bottom-4 left-5 z-[1] text-sm font-semibold text-white drop-shadow">{{ $title }}</span>
    </div>
@endif

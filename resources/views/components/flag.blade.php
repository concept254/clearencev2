@props(['iso', 'size' => 28])
<span {{ $attributes->merge(['class' => 'fi fis fi-' . strtolower($iso) . ' inline-block shrink-0 rounded-full ring-1 ring-black/10']) }}
      style="font-size: {{ $size }}px; width: 1em; height: 1em; line-height: 1em; background-size: cover;" role="img" aria-label="{{ strtoupper($iso) }} flag"></span>

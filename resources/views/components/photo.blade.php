@props(['name', 'width', 'height', 'sizes', 'alt', 'eager' => false])
<img {{ $attributes }}
     src="{{ asset("images/photos/{$name}.webp") }}"
     srcset="{{ asset("images/photos/{$name}-sm.webp") }} {{ intdiv($width, 2) }}w, {{ asset("images/photos/{$name}.webp") }} {{ $width }}w"
     sizes="{{ $sizes }}" width="{{ $width }}" height="{{ $height }}" decoding="async" alt="{{ $alt }}"
     @if ($eager) fetchpriority="high" @else loading="lazy" @endif>

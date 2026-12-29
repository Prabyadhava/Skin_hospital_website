@props(['name', 'sizes' => '100vw', 'width' => 1120, 'height' => 1400, 'eager' => false])
{{-- Decorative artwork, so alt is empty on purpose. --}}
@php($full = ['hero' => 2000, 'booking' => 2000, 'beauty' => 1400, 'nails' => 1400, 'arches' => 1200][$name] ?? 1120)
<img {{ $attributes }}
     src="{{ asset("images/art/{$name}.webp") }}"
     srcset="{{ asset("images/art/{$name}-sm.webp") }} {{ intdiv($full, 2) }}w, {{ asset("images/art/{$name}.webp") }} {{ $full }}w"
     sizes="{{ $sizes }}" width="{{ $width }}" height="{{ $height }}" alt="" decoding="async"
     @if ($eager) fetchpriority="high" @else loading="lazy" @endif>

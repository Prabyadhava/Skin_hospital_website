{{--
    Full-screen images that break into tiles on scroll, each revealing the next.
    slides:  list of image, tall (portrait crop), alt, title, text, href, link
             and, optionally, treatment (slug to open in the treatment dialog)
    options: overrides for DEFAULTS in resources/js/modules/fragments.js
--}}
@props(['slides', 'label', 'options' => []])
<section {{ $attributes->class('fragments') }} aria-label="{{ $label }}" data-fragments="{{ $options ? json_encode($options) : '' }}" style="--transitions: {{ count($slides) - 1 }}">
    <div class="fragments__stage">
        <canvas class="fragments__canvas" data-fragment-canvas aria-hidden="true"></canvas>
        <div class="fragments__shade" data-fragment-shade></div>
        <ul class="fragments__slides">
            @foreach ($slides as $slide)
                <li class="fragments__slide" data-fragment-slide>
                    <picture>
                        <source media="(max-aspect-ratio: 3/4)" srcset="{{ $slide['tall'] }}" width="900" height="1600">
                        <img src="{{ $slide['image'] }}" width="2000" height="1125" loading="lazy" decoding="async" alt="{{ $slide['alt'] }}">
                    </picture>
                    <div class="fragments__caption" data-fragment-caption>
                        <h2>{{ $slide['title'] }}</h2>
                        <p>{{ $slide['text'] }}</p>
                        <a class="text-link" href="{{ $slide['href'] }}" @isset($slide['treatment']) data-open-treatment="{{ $slide['treatment'] }}" @endisset>{{ $slide['link'] }}</a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

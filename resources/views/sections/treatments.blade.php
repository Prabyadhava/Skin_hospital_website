<section class="treatments" aria-labelledby="treatments-title" data-treatments-section>
    <div class="treatments__track" data-track>
        <div class="panel panel--intro" data-panel>
            <h2 id="treatments-title" data-lines>Our Services</h2>
            <p data-reveal>Comprehensive care for your skin, hair, and nails.</p>
        </div>

        @foreach ($treatments as $treatment)
            @php([$width, $height] = in_array($treatment['layout'], ['wide', 'full']) ? [1600, 1280] : [1200, 1500])
            <article class="panel panel--{{ $treatment['layout'] }}" data-panel>
                <div class="panel__mask" data-panel-mask>
                    <div class="panel__zoom"><x-photo :name="'gallery-'.$treatment['image']" :width="$width" :height="$height" sizes="(min-width: 1024px) 65vw, 100vw" :alt="$treatment['gallery_alt']" data-panel-image /></div>
                </div>
                <div class="panel__copy">
                    <h3 data-panel-title><a href="{{ route('services') }}#{{ $treatment['service'] }}" data-open-treatment="{{ $treatment['slug'] }}">{{ $treatment['name'] }}</a></h3>
                    <p data-panel-text>{{ $treatment['description'] }}</p>
                    <span class="panel__more" data-panel-text aria-hidden="true"><x-arrow /></span>
                </div>
            </article>
        @endforeach

        <div class="panel panel--all" data-panel>
            <ul>
                @foreach (App\Support\Clinic::treatments() as $item)
                    <li><a href="{{ route('services') }}#{{ $item['slug'] }}">{{ $item['name'] }}</a></li>
                @endforeach
            </ul>
            <a class="button" href="{{ route('services') }}"><span>View All Services</span></a>
        </div>
    </div>

    <div class="treatments__bar" data-track-bar>
        <span class="treatments__progress" aria-hidden="true"><span data-track-progress></span></span>
        <button class="round-button" type="button" aria-label="Previous treatment" data-track-step="-1"><x-arrow back /></button>
        <button class="round-button" type="button" aria-label="Next treatment" data-track-step="1"><x-arrow /></button>
    </div>
</section>

<section class="stories" aria-labelledby="stories-title">
    <div class="stories__head">
        <h2 id="stories-title" data-lines>Patient Stories</h2>
        <p data-reveal>See what our patients say about their experience at Srii Clinic.</p>
    </div>
    <div class="swiper stories__slider" data-stories>
        <div class="swiper-wrapper">
            @foreach (config('clinic.testimonials') as $story)
                <figure class="swiper-slide story">
                    <blockquote>{{ $story['quote'] }}</blockquote>
                    <figcaption>{{ $story['name'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
    <div class="stories__foot">
        <a class="text-link" href="{{ config('clinic.reviews_url') }}" target="_blank" rel="noopener">Read all reviews on Google</a>
        <div class="stories__nav">
            <button class="round-button" type="button" data-stories-prev><x-arrow back /></button>
            <button class="round-button" type="button" data-stories-next><x-arrow /></button>
        </div>
    </div>
</section>

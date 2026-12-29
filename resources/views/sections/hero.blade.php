<section class="hero" data-hero>
    <div class="hero__stage" data-hero-stage>
        <div class="hero__media" data-hero-media>
            <div class="hero__image" data-hero-image><x-photo name="hero" :width="2000" :height="1616" sizes="(min-width: 1024px) 75vw, 125vw" alt="Close-up of serum being applied to a woman’s cheek with a dropper" eager /></div>
            <div class="hero__scrim" data-hero-scrim></div>
            <div class="hero__veil" data-hero-veil></div>
        </div>
        <div class="hero__copy" data-hero-copy>
            <h1 data-hero-title>Care that blends <em>beauty</em> and <em>health!</em></h1>
            <div class="hero__support" data-hero-support>
                <p>{{ config('clinic.summary') }}</p>
                <div class="actions">
                    <a class="button" href="{{ App\Support\Clinic::bookingUrl() }}"><span>Book Appointment</span></a>
                    <a class="text-link" href="{{ route('services') }}">View Services</a>
                </div>
            </div>
        </div>
        <div class="hero__mission" data-hero-mission>
            <h2>Our Mission</h2>
            <p data-hero-words>{{ config('clinic.mission') }}</p>
        </div>
    </div>
</section>

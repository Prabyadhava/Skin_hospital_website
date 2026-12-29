<footer class="site-footer">
    <div class="site-footer__top">
        <p class="site-footer__line">Care that blends beauty and health.</p>
        <nav aria-label="Footer">
            <ul>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ App\Support\Clinic::bookingUrl() }}">Book Appointment</a></li>
            </ul>
        </nav>
    </div>
    <div class="site-footer__grid">
        @foreach (config('clinic.locations') as $location)
            <section>
                <h2>{{ $location['name'] }}</h2>
                <address>{!! collect($location['address'])->map(fn ($line) => e($line))->implode('<br>') !!}</address>
                <x-hours :location="$location" />
            </section>
        @endforeach
        <section>
            <h2>Contact</h2>
            <p><a href="{{ App\Support\Clinic::whatsappUrl() }}" target="_blank" rel="noopener">{{ config('clinic.phone') }}</a></p>
            <p><a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></p>
            <p><a href="{{ route('coming-soon') }}">Facebook</a> <a href="{{ route('coming-soon') }}">Instagram</a></p>
        </section>
    </div>
    <p class="site-footer__wordmark" aria-hidden="true">Srii Clinic</p>
    <p class="site-footer__legal">© {{ date('Y') }} Srii Clinic. All rights reserved.</p>
</footer>

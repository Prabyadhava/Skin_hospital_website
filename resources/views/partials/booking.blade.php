<section class="booking" aria-labelledby="booking-title">
    <div class="booking__art" data-parallax="10"><x-art name="booking" :width="2000" :height="1100" /></div>
    <div class="booking__body">
        <div class="booking__drop" data-lottie="{{ asset('animations/droplet.json') }}" aria-hidden="true"></div>
        <h2 id="booking-title" data-lines>@yield('booking-title', 'Ready to start your journey to healthier skin?')</h2>
        <p data-reveal>Whether you need treatment for a specific skin condition or want to enhance your natural beauty, Dr. Priya is here to help.</p>
        <div class="actions" data-reveal>
            <a class="button button--light" href="{{ App\Support\Clinic::bookingUrl() }}"><span>Book Appointment</span></a>
            <a class="text-link" href="{{ App\Support\Clinic::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp {{ config('clinic.phone') }}</a>
        </div>
    </div>
</section>

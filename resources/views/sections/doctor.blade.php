<section class="doctor" aria-labelledby="doctor-title">
    <figure class="doctor__portrait" data-mask>
        <img src="{{ asset('images/doctor-portrait.webp') }}" width="401" height="444" loading="lazy" decoding="async" alt="Portrait of {{ config('clinic.doctor.name') }}">
    </figure>
    <div class="doctor__intro">
        <h2 id="doctor-title" data-lines>{{ config('clinic.doctor.name') }}</h2>
        <p class="doctor__role" data-reveal>{{ config('clinic.doctor.credentials') }}<br>{{ config('clinic.doctor.role') }}</p>
        <p class="doctor__summary" data-reveal>{{ config('clinic.doctor.summary') }}</p>
        <a class="text-link" href="{{ route('about') }}" data-reveal>Read More About Dr. Priya</a>
    </div>
    @include('partials.journey')
</section>

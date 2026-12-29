@extends('layouts.app')
@section('title', 'About Dr. S. Mani Priya | Srii Clinic')
@section('description', config('clinic.doctor.summary'))

@section('content')
    <section class="page-head page-head--doctor">
        <div>
            <h1 data-lines>About {{ config('clinic.doctor.name') }}</h1>
            <p class="doctor__role" data-reveal>{{ config('clinic.doctor.credentials') }}<br>{{ config('clinic.doctor.role') }}</p>
            <blockquote data-reveal>{{ config('clinic.doctor.intro') }}</blockquote>
        </div>
        <figure class="doctor__portrait" data-mask>
            <img src="{{ asset('images/doctor-portrait.webp') }}" width="401" height="444" decoding="async" alt="Portrait of {{ config('clinic.doctor.name') }}">
        </figure>
    </section>

    <section class="chapter chapter--sage" aria-labelledby="journey-title">
        <h2 id="journey-title" data-lines>My Journey</h2>
        <p data-reveal>{{ config('clinic.doctor.return') }}</p>
        @include('partials.journey')
    </section>

    <section class="chapter" aria-labelledby="philosophy-title">
        <h2 id="philosophy-title" data-lines>My Philosophy</h2>
        <p data-reveal>{{ config('clinic.doctor.philosophy') }}</p>
    </section>

    <div class="band" data-mask><div data-parallax="10"><x-photo name="about-strip" :width="2000" :height="1200" sizes="(min-width: 1024px) 110vw, 160vw" alt="Serum dripping from a dropper into a glass bottle" /></div></div>

    <section class="chapter" aria-labelledby="personal-title">
        <h2 id="personal-title" data-lines>Personal Life</h2>
        <p data-reveal>{{ config('clinic.doctor.personal') }}</p>
    </section>

    @include('partials.booking')
@endsection

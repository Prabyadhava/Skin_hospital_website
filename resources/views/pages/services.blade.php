@extends('layouts.app')
@section('title', 'Services | Srii Clinic')
@section('description', 'Comprehensive dermatological and cosmetology solutions at Srii Clinic, Virudhunagar.')
@section('booking-title', 'Need a consultation?')

@section('content')
    <section class="page-head">
        <h1 data-lines>Our Services</h1>
        <p class="page-head__lead" data-reveal>Comprehensive dermatological and cosmetology solutions</p>
    </section>

    @include('partials.services-film')

    <section class="index" aria-label="All treatments" data-index>
        <ul>
            @foreach ($treatments as $treatment)
                <li id="{{ $treatment['slug'] }}">
                    <button type="button" data-open-treatment="{{ $treatment['slug'] }}">
                        <span class="index__thumb"><x-photo :name="'services/'.$treatment['slug']" :width="1200" :height="1500" sizes="(min-width: 1024px) 19vw, 96px" alt="" /></span>
                        <span class="index__name">{{ $treatment['name'] }}</span>
                        <span class="index__text">{{ $treatment['description'] }}</span>
                        <x-arrow />
                    </button>
                </li>
            @endforeach
        </ul>
    </section>

    @include('partials.booking')
    @include('partials.treatment-dialog')
@endsection

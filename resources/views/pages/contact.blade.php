@extends('layouts.app')
@section('title', 'Contact | Srii Clinic')
@section('description', 'Clinic locations, consulting hours and contact details for Srii Clinic in Virudhunagar and Soolakkarai.')

@section('content')
    <section class="page-head">
        <h1 data-lines>Contact Us</h1>
        <p class="page-head__lead" data-reveal>We'd love to hear from you. Get in touch with us.</p>
    </section>

    <section class="contact" aria-labelledby="message-title">
        <div class="contact__details" data-reveal>
            <h2>Contact Information</h2>
            <p><a href="{{ App\Support\Clinic::whatsappUrl() }}" target="_blank" rel="noopener">{{ config('clinic.phone') }}</a></p>
            <p><a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></p>
            <a class="button" href="{{ App\Support\Clinic::bookingUrl() }}"><span>Book Appointment</span></a>
        </div>

        <form class="form" id="message" method="POST" action="{{ route('contact.send') }}" novalidate>
            @csrf
            <h2 id="message-title">Send us a Message</h2>
            <p class="form__note">This opens WhatsApp with your message ready to send.</p>
            @foreach ([
                ['name', 'Name', 'text', 'name', true],
                ['phone', 'Phone', 'tel', 'tel', true],
                ['email', 'Email (optional)', 'email', 'email', false],
            ] as [$field, $label, $type, $autocomplete, $required])
                <div class="field">
                    <label for="{{ $field }}">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" @required($required) @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)<p class="field__error" id="{{ $field }}-error">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="field">
                <label for="body">How can we help you?</label>
                <textarea id="body" name="message" rows="5" maxlength="1000" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                @error('message')<p class="field__error" id="message-error">{{ $message }}</p>@enderror
            </div>
            <button class="button" type="submit"><span>Continue on WhatsApp</span></button>
        </form>
    </section>

    @include('sections.locations')
@endsection

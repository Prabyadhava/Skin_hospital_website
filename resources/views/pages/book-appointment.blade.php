@extends('layouts.app')
@section('title', 'Book an Appointment | Srii Clinic')
@section('description', 'Request an appointment with Dr. S. Mani Priya at Virudhunagar, Soolakkarai or online.')

@php
    use App\Support\Appointments;
    $online = Appointments::ONLINE;
    $groups = collect($places)->flatMap(fn ($place, $key) => collect($place['sessions'])->keys()->map(fn ($day) => [
        'place' => $key, 'day' => $day, 'times' => Appointments::startTimes($key, $day),
        'legend' => $place['name'].', '.($day === 'sunday' ? 'Sunday' : 'Monday to Saturday'),
    ]))->filter(fn ($group) => $group['times']);
@endphp

@section('content')
    <section class="page-head">
        <h1 data-lines>Book Your Appointment</h1>
        <p class="page-head__lead" data-reveal>Choose a clinic and a time that suits you. We confirm every appointment on WhatsApp.</p>
    </section>

    <section class="book" aria-label="Appointment request">
        <form class="book__form" id="booking-form" method="POST" action="{{ route('book-appointment.send') }}" novalidate data-booking>
            @csrf

            @if ($errors->any())
                <div class="book__errors" role="alert">
                    <p>Please check these before continuing:</p>
                    <ul>@foreach ($errors->keys() as $key)<li><a href="#field-{{ $key }}">{{ $errors->first($key) }}</a></li>@endforeach</ul>
                </div>
            @endif

            <fieldset class="step" id="field-place" tabindex="-1">
                <legend>Where would you like to be seen?</legend>
                <div class="choices choices--places">
                    @foreach ($places as $key => $place)
                        <label class="choice">
                            <input type="radio" name="place" value="{{ $key }}" data-name="{{ $place['name'] }}" @checked(old('place') === $key)>
                            <span class="choice__title">{{ $place['name'] }}</span>
                            @if ($key === $online)
                                <span>Video call via Google Meet</span>
                            @else
                                <span>@foreach ($place['hours'] as $day => $time){{ $day }}: {{ $time }}@if (! $loop->last)<br>@endif @endforeach</span>
                            @endif
                        </label>
                    @endforeach
                </div>
                @error('place')<p class="field__error">{{ $message }}</p>@enderror
            </fieldset>

            <div class="step field" id="field-treatment" tabindex="-1">
                <label class="step__label" for="treatment">What is the visit for?</label>
                <select id="treatment" name="treatment" required @error('treatment') aria-invalid="true" aria-describedby="treatment-error" @enderror>
                    <option value="">Choose a treatment</option>
                    @foreach ($treatments as $treatment)
                        <option @selected(old('treatment', $chosen) === $treatment)>{{ $treatment }}</option>
                    @endforeach
                </select>
                @error('treatment')<p class="field__error" id="treatment-error">{{ $message }}</p>@enderror
            </div>

            <fieldset class="step" id="field-date" tabindex="-1">
                <legend>Which day?</legend>
                <div class="choices choices--days">
                    @foreach ($dates as $date)
                        <label class="choice choice--day">
                            <input type="radio" name="date" value="{{ $date->toDateString() }}" data-day="{{ $date->isSunday() ? 'sunday' : 'weekday' }}" data-name="{{ $date->format('l, j F') }}" @checked(old('date') === $date->toDateString())>
                            <span>{{ $date->format('D') }}</span>
                            <span class="choice__title">{{ $date->format('j') }}</span>
                            <span>{{ $date->format('M') }}</span>
                        </label>
                    @endforeach
                </div>
                @error('date')<p class="field__error">{{ $message }}</p>@enderror
            </fieldset>

            <fieldset class="step" id="field-time" tabindex="-1">
                <legend>What time?</legend>
                <p class="step__hint" data-time-hint role="status" hidden></p>
                @foreach ($groups as $group)
                    <div class="times" data-times="{{ $group['place'] }}-{{ $group['day'] }}">
                        <p class="times__label">{{ $group['legend'] }}</p>
                        <div class="choices choices--times">
                            @foreach ($group['times'] as $time)
                                <label class="choice choice--time">
                                    <input type="radio" name="time" value="{{ $time }}" data-name="{{ Appointments::label($time) }}" @checked(old('time') === $time && old('place') === $group['place'])>
                                    <span>{{ Appointments::label($time) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @error('time')<p class="field__error">{{ $message }}</p>@enderror
            </fieldset>

            <fieldset class="step step--details">
                <legend>Your details</legend>
                @foreach ([
                    ['name', 'Full name', 'text', 'name'],
                    ['phone', 'Phone number', 'tel', 'tel'],
                    ['town', 'Town or city', 'text', 'address-level2'],
                    ['email', 'Email', 'email', 'email'],
                ] as [$field, $label, $type, $autocomplete])
                    <div class="field" id="field-{{ $field }}" tabindex="-1">
                        <label for="{{ $field }}">{{ $label }}@if ($field === 'email') <span data-email-note>(needed for online consultations)</span>@endif</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" @required($field !== 'email') @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)<p class="field__error" id="{{ $field }}-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div class="field field--wide" id="field-notes" tabindex="-1">
                    <label for="notes">Anything we should know? (optional)</label>
                    <textarea id="notes" name="notes" rows="4" maxlength="500" @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror>{{ old('notes') }}</textarea>
                    @error('notes')<p class="field__error" id="notes-error">{{ $message }}</p>@enderror
                </div>
            </fieldset>

            <div class="book__send">
                <button class="button" type="submit"><span>Continue on WhatsApp</span></button>
                <p>WhatsApp opens with your request filled in. Press send there, and your appointment is set once the clinic replies to confirm.</p>
            </div>
        </form>

        <aside class="book__aside">
            <div class="book__photo"><x-photo name="general" :width="1200" :height="960" sizes="(min-width: 1024px) 30vw, 92vw" alt="" /></div>
            <div class="book__summary" data-summary hidden>
                <h2>Your request</h2>
                <dl>
                    @foreach (['place' => 'Where', 'treatment' => 'For', 'date' => 'Day', 'time' => 'Time'] as $key => $label)
                        <div><dt>{{ $label }}</dt><dd data-summary-{{ $key }}>Not chosen yet</dd></div>
                    @endforeach
                </dl>
            </div>
            <p>Prefer to talk first? <a href="{{ App\Support\Clinic::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp {{ config('clinic.phone') }}</a></p>
        </aside>
    </section>
@endsection

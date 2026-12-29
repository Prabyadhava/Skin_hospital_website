@php
    $days = ['weekday' => 'Mon-Sat', 'sunday' => 'Sunday'];
    $sessions = collect(config('clinic.locations'))->map(fn ($l) => ['name' => $l['name'], 'sessions' => $l['sessions']]);
@endphp
<section class="locations" aria-labelledby="locations-title">
    <div class="locations__head">
        <h2 id="locations-title" data-lines>Two clinics, open evenings</h2>
        <p class="locations__status" data-status='@json($sessions)' hidden></p>
    </div>

    {{-- The same hours appear as text in the cards below. --}}
    <div class="evening" aria-hidden="true" data-evening>
        <div class="evening__scale">@foreach (['5', '6', '7', '8', '9 PM'] as $hour)<span>{{ $hour }}</span>@endforeach</div>
        @foreach ($days as $key => $label)
            <div class="evening__row">
                <span class="evening__day">{{ $label }}</span>
                <div class="evening__lane">
                    @foreach (App\Support\Clinic::evening($key) as $slot)
                        <span class="slot slot--{{ $slot['key'] }} @if ($slot['span'] < 3) slot--short @endif" style="grid-column: {{ $slot['start'] }} / span {{ $slot['span'] }}" data-slot>
                            <b>{{ $slot['location'] }}</b><i>{{ $slot['label'] }}</i>
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="locations__cards">
        @foreach (config('clinic.locations') as $location)
            <article class="clinic clinic--{{ $location['key'] }}" data-reveal>
                <h3>{{ $location['name'] }}</h3>
                <address>{!! collect($location['address'])->map(fn ($line) => e($line))->implode('<br>') !!}</address>
                <x-hours :location="$location" />
                <a class="text-link" href="{{ $location['map_url'] }}" target="_blank" rel="noopener" aria-label="Get directions to the {{ $location['name'] }} clinic">Get directions</a>
            </article>
        @endforeach
    </div>
</section>

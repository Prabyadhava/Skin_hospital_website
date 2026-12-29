<ol class="journey" data-journey>
    @foreach (config('clinic.doctor.journey') as $step)
        <li><strong>{{ $step['place'] }}</strong><span>{{ $step['detail'] }}</span></li>
    @endforeach
</ol>

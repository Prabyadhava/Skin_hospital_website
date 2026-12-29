@props(['location'])
<dl {{ $attributes->class('hours') }}>
    @foreach ($location['hours'] as $day => $time)
        <div><dt>{{ $day }}</dt><dd>{{ $time }}</dd></div>
    @endforeach
</dl>

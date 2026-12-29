@php
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => collect(config('clinic.locations'))->map(fn ($location) => [
            '@type' => 'MedicalClinic',
            'name' => config('clinic.name').', '.$location['name'],
            'url' => url('/'),
            'image' => asset('images/logo.jpg'),
            'telephone' => config('clinic.phone'),
            'email' => config('clinic.email'),
            'medicalSpecialty' => 'Dermatology',
            'hasMap' => $location['map_url'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $location['postal']['street'],
                'addressLocality' => 'Virudhunagar',
                'addressRegion' => 'Tamil Nadu',
                'postalCode' => $location['postal']['code'],
                'addressCountry' => 'IN',
            ],
            'openingHoursSpecification' => collect($location['sessions'])->flatMap(fn ($slots, $day) => collect($slots)->map(fn ($slot) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $day === 'sunday' ? ['Sunday'] : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => $slot[0],
                'closes' => $slot[1],
            ]))->values()->all(),
        ])->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

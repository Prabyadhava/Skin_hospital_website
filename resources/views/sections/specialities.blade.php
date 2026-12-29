<section class="specialities" aria-labelledby="specialities-title" data-photos>
    <h2 id="specialities-title" data-lines>Our Specialities</h2>
    <ul class="specialities__grid">
        @foreach ($treatments as $treatment)
            <li class="speciality" data-card>
                <div class="speciality__photo" data-card-image data-mask>
                    <x-photo :name="$treatment['image']" :width="1200" :height="960" sizes="(min-width: 1400px) 660px, (min-width: 600px) 47vw, 92vw" :alt="$treatment['photo_alt']" />
                </div>
                <h3><a href="{{ route('services') }}#{{ $treatment['service'] }}" data-open-treatment="{{ $treatment['slug'] }}">{{ $treatment['name'] }}</a></h3>
            </li>
        @endforeach
    </ul>
    <p class="specialities__note">Photos are for illustration.</p>
</section>

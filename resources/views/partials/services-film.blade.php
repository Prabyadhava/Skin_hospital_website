{{-- Silent film of the main treatments. Every title in it also appears as text on this page. --}}
<section class="film" aria-label="Treatments film">
    <div class="film__frame" data-mask>
        <video data-film muted loop playsinline controls preload="none" width="1600" height="900"
               poster="{{ asset('videos/services-poster.webp') }}"
               aria-label="A short silent film showing the clinic's main treatments: general dermatology, acne, hair fall, skin care and beauty, wart and mole removal, and nail diseases">
            <source src="{{ asset('videos/services-small.mp4') }}" type="video/mp4" media="(max-width: 767px)">
            <source src="{{ asset('videos/services.mp4') }}" type="video/mp4">
        </video>
        <button class="film__toggle" type="button" data-film-toggle hidden>Play film</button>
    </div>
</section>

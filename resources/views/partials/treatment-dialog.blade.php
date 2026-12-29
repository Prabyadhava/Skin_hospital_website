{{-- Detail view shared by the homepage gallery and the services list. --}}
@push('dialogs')
<dialog class="detail" aria-labelledby="detail-title" data-detail data-lenis-prevent>
    <div class="detail__media" data-detail-media><img src="data:," alt=""></div>
    <div class="detail__body" data-detail-body>
        <div class="detail__bar">
            <button class="round-button" type="button" aria-label="Previous treatment" data-detail-step="-1"><x-arrow back /></button>
            <button class="round-button" type="button" aria-label="Next treatment" data-detail-step="1"><x-arrow /></button>
            <button class="detail__close" type="button" data-detail-close>Close</button>
        </div>
        <div class="detail__copy" aria-live="polite">
            <h2 id="detail-title" data-detail-title></h2>
            <p class="detail__lead" data-detail-description></p>
        </div>
        <p class="detail__news" data-detail-news></p>
        <div class="actions">
            <a class="button" href="{{ App\Support\Clinic::bookingUrl() }}" data-detail-book><span>Book Appointment</span></a>
            <a class="text-link" href="#" target="_blank" rel="noopener" data-detail-whatsapp>Ask on WhatsApp</a>
        </div>
        <div class="detail__care" data-detail-care>
            <div>
                <h3>Symptoms</h3>
                <ul data-detail-symptoms></ul>
            </div>
            <div>
                <h3>Common reasons</h3>
                <ul data-detail-reasons></ul>
            </div>
            <div>
                <h3>Foods to avoid</h3>
                <ul data-detail-avoid></ul>
                <p data-detail-food></p>
            </div>
        </div>
        <p class="detail__note">This is general information. The doctor will advise what is right for you.</p>
        <div class="detail__where">
            @foreach (config('clinic.locations') as $location)
                <div><h3>{{ $location['name'] }}</h3><x-hours :location="$location" /></div>
            @endforeach
        </div>
    </div>
</dialog>
<script type="application/json" data-treatments>{!! $treatments->values()->toJson(JSON_HEX_TAG) !!}</script>
@endpush

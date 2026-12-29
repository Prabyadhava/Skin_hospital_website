# Srii Clinic website

Laravel, Blade, plain CSS and vanilla JavaScript (GSAP, Lenis, Swiper, Lottie), built with Vite.
No database is needed: sessions and cache use files.

## Run it

    composer install
    npm install
    npm run build
    php artisan serve

Use `npm run dev` alongside `php artisan serve` while editing CSS or JavaScript. Run tests with `php artisan test`.

## Where things are

- `config/clinic.php`: all content (treatments, doctor, hours, addresses, testimonials, phone)
- `config/care.php`: symptoms, reasons, food advice and reassurance in the treatment pop-up (the doctor should approve changes)
- `resources/views/sections`: homepage sections; `pages`: each page; `partials`: shared parts
- `resources/css/treatments.css` and `resources/js/modules/treatments.js`: the horizontal gallery
- `public/images/art`: rendered artwork, each with a half-size `-sm` version

## Images that break into tiles

`<x-fragments>` pins a full-screen image and breaks it into tiles on scroll, revealing the next. To use it elsewhere, pass it
`slides` (see `resources/views/sections/treatment-fragments.blade.php`). Optional `:options` change it per section:
`columns` (phone, tablet, desktop), `distance`, `rotation`, `zoom`, `seed`. Defaults are at the top of
`resources/js/modules/fragments.js`; `--pace` in `resources/css/fragments.css` sets how much scrolling each change takes.

## Booking

`/book-appointment` checks the request, then opens WhatsApp with the details filled in. Nothing is stored,
and two people can ask for the same time, so the clinic confirms each request by reply. Days and times come from
`sessions` in `config/clinic.php`. To send the buttons elsewhere, set `CLINIC_BOOKING_URL` in `.env`.

## Services film

`public/videos` holds the silent film on `/services`: `services.mp4`, a smaller `services-small.mp4` for phones, and the
`services-poster.webp` still. The treatment names are part of the picture, so the film must be remade if they change.

## Photos

`public/images/photos` holds stock photos from Unsplash (free for commercial use under the Unsplash License).
They do not show the clinic, its staff or its patients. Replace a file of the same name to swap in a real photo.

- general: https://images.unsplash.com/photo-1758691462863-9e1b8a863140
- acne: https://images.unsplash.com/photo-1552693673-1bf958298935
- hair: https://images.unsplash.com/photo-1785860458107-5be1a99d4188
- beauty: https://images.unsplash.com/photo-1713085085470-fba013d67e65
- removal: https://images.unsplash.com/photo-1676312754401-d97fe43c2c4b
- nails: https://images.unsplash.com/photo-1610992015762-45dca7fa3a85
- full/general, full/acne, full/nails (and `-tall`): same photos as gallery-general, gallery-acne, gallery-nails
- full/hair, full/beauty, full/removal (and `-tall`): same photos as hair, beauty, removal
- about-facial: https://images.unsplash.com/photo-1570172619644-dfd03ed5d881
- about-serum: https://images.unsplash.com/photo-1552256031-811fa8f0a7b1
- about-cream: https://images.unsplash.com/photo-1761718209835-c8586b7dcac0
- hero: https://images.unsplash.com/photo-1679583533257-f4d060b0d2c9

- gallery-general: https://images.unsplash.com/photo-1561228987-8e7379dde477
- gallery-acne: https://images.unsplash.com/photo-1660646463659-df77c1580723
- gallery-hair: https://images.unsplash.com/photo-1573651235591-221193be5229
- gallery-beauty: https://images.unsplash.com/photo-1728727242233-0924178c1fb1
- gallery-removal: https://images.unsplash.com/photo-1637851497145-0faa2e456081
- gallery-nails: https://images.unsplash.com/photo-1630843599725-32ead7671867
- about-strip: https://images.unsplash.com/photo-1605040056130-38d9faad3534
- services/general-dermatology: https://images.unsplash.com/photo-1561228987-8e7379dde477
- services/acne-treatment: https://images.unsplash.com/photo-1660646463659-df77c1580723
- services/vitiligo-treatment: https://images.unsplash.com/photo-1676045463734-e72771f99c73
- services/wart-removal: https://images.unsplash.com/photo-1714747453609-1cb3acaccf62
- services/hair-fall-treatment: https://images.unsplash.com/photo-1573651235591-221193be5229
- services/skin-care-beauty-treatments: https://images.unsplash.com/photo-1728727242233-0924178c1fb1
- services/mole-spot-removal: https://images.unsplash.com/photo-1676312754401-d97fe43c2c4b
- services/facial-treatments: https://images.unsplash.com/photo-1646457417455-77a66a9fcf34
- services/nail-diseases: https://images.unsplash.com/photo-1630843599725-32ead7671867
- services/skin-allergy-treatment: https://images.unsplash.com/photo-1571784093358-94842bd35d81
- services/molluscum-removal: https://images.unsplash.com/photo-1662837775286-7e6258c7c595
- services/corn-foot-removal: https://images.unsplash.com/photo-1706795033796-0057e5864e6d
- services/sebaceous-cyst-removal: https://images.unsplash.com/photo-1651135476167-34e4cce7134d

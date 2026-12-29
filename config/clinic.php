<?php

/*
|--------------------------------------------------------------------------
| Srii Clinic content
|--------------------------------------------------------------------------
|
| All clinic facts shown on the site live here, taken from sriiclinic.com.
| Edit this file (not the Blade templates) when details change.
|
*/

return [

    'name' => 'Srii Clinic',
    'summary' => 'Expert dermatology and cosmetology care by Dr. S. Mani Priya. Accessible, affordable, and compassionate treatments for everyone.',
    'mission' => 'At Srii Clinic, we believe that quality skin care is a right, not a privilege. Our mission is to provide accessible, affordable, and compassionate dermatological care to individuals and families, regardless of their financial circumstances. Because healthy skin shouldn’t be a luxury—it should be for everyone.',

    'booking_url' => env('CLINIC_BOOKING_URL'),
    'phone' => '+91 9442722617',
    'whatsapp' => '919442722617',
    'email' => 'priya@sriiclinic.com',
    'reviews_url' => 'https://www.google.com/maps/place/Srii+Clinic/@9.585489,77.9569706,17z/data=!4m8!3m7!1s0x3b012d591e29fe3d:0x70bae3fd1c38cff8!8m2!3d9.585489!4d77.9569706!9m1!1b1!16s%2Fg%2F11sn3q3lmc?entry=ttu',

    'doctor' => [
        'name' => 'Dr. S. Mani Priya',
        'credentials' => 'M.B.B.S, M.D(DVL)',
        'role' => 'Dermatologist & Cosmetologist',
        'intro' => 'My name is Mani Priya, I’m a dermatologist. I am dedicated to making quality skin care accessible to everyone.',
        'summary' => 'Dedicated to making quality skin care accessible to everyone. With a journey starting in Virudhunagar and expertise from Stanley Medical College and Coimbatore Medical College, Dr. Priya brings world-class dermatological care back to her community.',
        'journey' => [
            ['place' => 'Virudhunagar', 'detail' => 'High school at P.S.Chidambara Nadar Senior English School'],
            ['place' => 'Chennai', 'detail' => 'M.B.B.S at Stanley Medical College'],
            ['place' => 'Coimbatore', 'detail' => 'M.D. Dermatology at Coimbatore Medical College'],
            ['place' => 'Home again', 'detail' => 'Serving the community in Virudhunagar'],
        ],
        'return' => 'After years of study and training, I knew I wanted to return home and serve the community that shaped me.',
        'philosophy' => 'As a doctor, I believe that healthy skin should not be a luxury reserved for a few—it should be available to all. That’s why I am passionate about providing affordable and compassionate dermatological care, especially for families who might otherwise struggle to access it.',
        'personal' => 'Beyond my work, I am also a proud parent to two wonderful daughters, who constantly remind me of the importance of nurturing and care—values I bring into my practice every day. I look forward to helping you and your family achieve healthier skin with treatments designed for real people and real lives.',
    ],

    /*
    | Homepage gallery. "layout" picks the panel design in
    | resources/css/treatments.css; "service" is the matching row on /services.
    | "photo_alt" describes public/images/photos/{image}.webp, used in the
    | "Our Specialities" grid; "gallery_alt" describes gallery-{image}.webp,
    | used in the horizontal gallery; "full_alt" describes full/{image}.webp and
    | its -tall crop, used in the full-screen section that breaks into tiles.
    */
    'featured' => [
        ['slug' => 'general-dermatology', 'service' => 'general-dermatology', 'name' => 'General Dermatology', 'description' => 'Diagnosis and treatment of all skin conditions.', 'image' => 'general', 'layout' => 'tall', 'photo_alt' => 'A doctor talking with a patient across a desk', 'gallery_alt' => 'Close-up of a neck and shoulder with a small mole', 'full_alt' => 'Close-up of a neck and shoulder with a small mole'],
        ['slug' => 'acne-treatment', 'service' => 'acne-treatment', 'name' => 'Acne Treatment', 'description' => 'Effective solutions for acne and acne scars.', 'image' => 'acne', 'layout' => 'arch', 'photo_alt' => 'Gloved hands treating a woman’s cheek with a skin care instrument', 'gallery_alt' => 'Side view of a face with acne on the cheek', 'full_alt' => 'Side view of a face with acne on the cheek'],
        ['slug' => 'hair-fall-treatment', 'service' => 'hair-fall-treatment', 'name' => 'Hair Fall Treatment', 'description' => 'Advanced therapies for hair restoration.', 'image' => 'hair', 'layout' => 'split', 'photo_alt' => 'A scalp treatment being given along a woman’s hairline', 'gallery_alt' => 'Long, smooth brown hair seen from behind', 'full_alt' => 'A scalp treatment being given along a hairline'],
        ['slug' => 'skin-care-beauty', 'service' => 'skin-care-beauty-treatments', 'name' => 'Skin Care & Beauty', 'description' => 'Rejuvenating treatments for glowing skin.', 'image' => 'beauty', 'layout' => 'wide', 'photo_alt' => 'A facial treatment with a handheld device', 'gallery_alt' => 'A smiling woman with cream on her cheek', 'full_alt' => 'A facial treatment with a handheld device'],
        ['slug' => 'wart-mole-removal', 'service' => 'wart-removal', 'name' => 'Wart & Mole Removal', 'description' => 'Safe and quick removal procedures.', 'image' => 'removal', 'layout' => 'round', 'photo_alt' => 'A mole on the skin seen through a magnifying glass', 'gallery_alt' => 'A woman’s face with a few small moles', 'full_alt' => 'A mole on the skin seen through a magnifying glass'],
        ['slug' => 'nail-diseases', 'service' => 'nail-diseases', 'name' => 'Nail Diseases', 'description' => 'Treatment for fungal infections and other nail issues.', 'image' => 'nails', 'layout' => 'full', 'photo_alt' => 'A hand with healthy, neat nails', 'gallery_alt' => 'A hand with short, healthy nails', 'full_alt' => 'A hand with short, healthy nails'],
    ],

    /*
    | Full list on /services. Rows without a description use the default.
    | Each photo is public/images/photos/services/{slug}.webp.
    */
    'default_description' => 'Professional care and treatment.',
    'treatments' => [
        ['slug' => 'general-dermatology', 'name' => 'General Dermatology', 'description' => 'Diagnosis and treatment of all skin conditions.'],
        ['slug' => 'acne-treatment', 'name' => 'Acne Treatment', 'description' => 'Effective solutions for acne and acne scars.'],
        ['slug' => 'vitiligo-treatment', 'name' => 'Vitiligo Treatment'],
        ['slug' => 'wart-removal', 'name' => 'Wart Removal'],
        ['slug' => 'hair-fall-treatment', 'name' => 'Hair Fall Treatment', 'description' => 'Advanced therapies for hair restoration.'],
        ['slug' => 'skin-care-beauty-treatments', 'name' => 'Skin Care & Beauty Treatments', 'description' => 'Rejuvenating treatments for glowing skin.'],
        ['slug' => 'mole-spot-removal', 'name' => 'Mole/Spot Removal'],
        ['slug' => 'facial-treatments', 'name' => 'Facial Treatments'],
        ['slug' => 'nail-diseases', 'name' => 'Nail Diseases', 'description' => 'Treatment for fungal infections and other nail issues.'],
        ['slug' => 'skin-allergy-treatment', 'name' => 'Skin Allergy Treatment'],
        ['slug' => 'molluscum-removal', 'name' => 'Molluscum Removal'],
        ['slug' => 'corn-foot-removal', 'name' => 'Corn Foot Removal'],
        ['slug' => 'sebaceous-cyst-removal', 'name' => 'Sebaceous Cyst Removal'],
    ],

    /* Online consultations: the times offered on the booking page, 24-hour IST. */
    'online' => [
        'name' => 'Online consultation',
        'sessions' => ['weekday' => [['10:00', '14:00']], 'sunday' => [['10:00', '14:00']]],
    ],

    'testimonials' => [
        ['name' => 'Priya S.', 'quote' => 'Dr. Priya is amazing! She really listened to my concerns and explained the treatment clearly. My skin has never looked better.'],
        ['name' => 'Karthik R.', 'quote' => 'Great experience at Srii Clinic. The staff is very friendly and the clinic is very clean. Highly recommend for any skin issues.'],
        ['name' => 'Lakshmi M.', 'quote' => 'Professional and caring doctor. Best dermatologist in Virudhunagar. Saw results very quickly after following her advice.'],
        ['name' => 'Suresh K.', 'quote' => 'Very satisfied with the treatment. Dr. Mani Priya is very knowledgeable and patient. Affordable and effective care.'],
        ['name' => 'Anitha G.', 'quote' => 'I visited for hair fall treatment and the results are fantastic. Thank you Dr. Priya for your wonderful care!'],
    ],

    /*
    | "sessions" drives the evening timetable and the live status line.
    | Keys: "weekday" = Monday to Saturday, "sunday" = Sunday. 24-hour, IST.
    | Keep it in step with "hours", which is the text visitors read.
    */
    'locations' => [
        [
            'key' => 'virudhunagar',
            'name' => 'Virudhunagar',
            'address' => ['3A, Andi Kinatru Street,', 'near TELC School,', 'Virudhunagar, Tamil Nadu 626001'],
            'postal' => ['street' => '3A, Andi Kinatru Street, near TELC School', 'code' => '626001'],
            'hours' => ['Mon-Sat' => '6 PM - 8 PM', 'Sun' => 'Closed'],
            'sessions' => ['weekday' => [['18:00', '20:00']], 'sunday' => []],
            'map_url' => 'https://www.google.com/maps/search/?api=1&query=3A,+Andi+Kinatru+Street,+near+TELC+School,+Virudhunagar,+Tamil+Nadu+626001',
        ],
        [
            'key' => 'soolakkarai',
            'name' => 'Soolakkarai',
            'address' => ['Dr.Priya’s clinic/SRII CLINIC,', 'opposite to KVS Matriculation School,', 'Collectorate, Virudhunagar, Kooraikundu, Tamil Nadu 626002'],
            'postal' => ['street' => 'Opposite to KVS Matriculation School, Collectorate, Kooraikundu', 'code' => '626002'],
            'hours' => ['Mon-Sat' => '5:30-6 PM & 8-9 PM', 'Sun' => '4:30 PM - 9 PM'],
            'sessions' => ['weekday' => [['17:30', '18:00'], ['20:00', '21:00']], 'sunday' => [['16:30', '21:00']]],
            'map_url' => 'https://www.google.com/maps/search/?api=1&query=Dr.Priya%27s+clinic%2FSRII+CLINIC%2C+opposite+to+KVS+matriculation+school%2C+collectorate%2C+Virudhunagar%2C+Kooraikundu%2C+Tamil+Nadu+626002%2C+India',
        ],
    ],

];

<?php

/*
| Patient information shown in the treatment pop-up, one entry per slug in
| "treatments" in config/clinic.php. "good_news" reassures without promising a
| cure that does not exist. "avoid" lists foods and may be empty; "food_note"
| is always shown. The doctor should approve any change to this text.
*/
return [
    'general-dermatology' => [
        'good_news' => 'Don’t worry. Most skin problems improve well once the cause is found and treated.',
        'symptoms' => ['Itching, redness or a rash', 'Dry, flaky or cracked skin', 'Patches, bumps or a change in skin colour', 'Pain, swelling or pus'],
        'reasons' => ['Infections from fungi, bacteria or viruses', 'Allergies and irritation', 'Hormones, stress or family history', 'Sun, heat and sweat'],
        'avoid' => [],
        'food_note' => 'It depends on the condition. Most skin problems are not caused by food, so please don’t stop foods on a guess. The doctor will tell you if any matter for you.',
    ],
    'acne-treatment' => [
        'good_news' => 'Don’t worry. Acne is very treatable. Most people see their skin improve within two to three months of regular treatment.',
        'symptoms' => ['Blackheads and whiteheads', 'Red or pus-filled pimples', 'Painful lumps under the skin', 'Dark marks or scars'],
        'reasons' => ['Oily skin and blocked pores', 'Hormone changes, such as in the teenage years or before periods', 'Family history', 'Oily creams, make-up or hair oil'],
        'avoid' => ['Sweets, cakes and sugary drinks', 'White bread, maida and other refined foods', 'Milk or whey protein, if you notice they make it worse'],
        'food_note' => 'Cutting down helps some people. Food is only one part of acne, and it is not your fault.',
    ],
    'vitiligo-treatment' => [
        'good_news' => 'Don’t worry. Vitiligo is not contagious and it is not your fault. There is no permanent cure yet, but treatment brings colour back for many people, especially when started early.',
        'symptoms' => ['White or pale patches on the skin', 'Often starts on the face, hands or around body openings', 'Hair turning white over a patch', 'Usually no pain or itching'],
        'reasons' => ['The immune system affects the cells that give skin its colour', 'Family history', 'Skin injury or severe sunburn, in people who are prone to it', 'Sometimes linked to thyroid problems'],
        'avoid' => [],
        'food_note' => 'No food is proven to cause vitiligo, including milk, fish and sour foods. Eat a normal, balanced diet.',
    ],
    'wart-removal' => [
        'good_news' => 'Don’t worry. Most warts are harmless and can be removed. If one comes back, it can be treated again.',
        'symptoms' => ['Small, rough, raised bumps', 'Tiny black dots inside the bump', 'Often on the hands, fingers or feet', 'Pain when walking, if on the sole'],
        'reasons' => ['A common skin virus (HPV)', 'Touching a wart, or sharing towels and razors', 'Small cuts, shaving or nail biting', 'Low immunity'],
        'avoid' => [],
        'food_note' => 'None. Warts come from a virus, not from food. Avoid picking or cutting them, as this can spread them.',
    ],
    'hair-fall-treatment' => [
        'good_news' => 'Don’t worry. Most hair fall can be treated, and starting early gives the best results. Hair lost after fever, stress or childbirth usually grows back.',
        'symptoms' => ['More hair on the comb, pillow or in the bath', 'A widening parting or thinning on top', 'A receding hairline', 'Round bald patches'],
        'reasons' => ['Family history and hormones', 'Stress, fever, illness or childbirth', 'Low iron or protein', 'Thyroid problems', 'Tight hairstyles'],
        'avoid' => ['Crash diets and skipping meals', 'High-dose vitamin A or selenium supplements without advice'],
        'food_note' => 'No everyday food causes hair fall. Eat enough protein and iron, such as eggs, dal, fish and greens.',
    ],
    'skin-care-beauty-treatments' => [
        'good_news' => 'Don’t worry. Tanning, dullness and uneven tone usually improve with regular care and daily sun protection.',
        'symptoms' => ['Dull or tired-looking skin', 'Tanning and uneven tone', 'Dark spots or pigmentation', 'Fine lines, dryness or rough texture'],
        'reasons' => ['Sun without sunscreen', 'Harsh soaps, bleach, or steroid creams used without advice', 'Smoking, stress and poor sleep', 'Natural ageing'],
        'avoid' => ['Too many sweets and sugary drinks', 'Alcohol'],
        'food_note' => 'Cutting down is good for your health, but sun protection does more for your skin than any food.',
    ],
    'mole-spot-removal' => [
        'good_news' => 'Don’t worry. Most moles are harmless, and removal is usually a short procedure. See a doctor soon if a mole bleeds or changes in size, shape or colour.',
        'symptoms' => ['A brown, black or skin-coloured spot', 'Flat or slightly raised', 'Usually no pain', 'A mole that catches on clothes or shaving'],
        'reasons' => ['Colour-making cells growing together in one place', 'Family history', 'Sun exposure', 'Hormone changes, such as in pregnancy'],
        'avoid' => [],
        'food_note' => 'None. No food causes moles, and no food removes them. Please don’t use acids or pastes at home.',
    ],
    'facial-treatments' => [
        'good_news' => 'Facials suit most people and usually need little recovery time. Tell the doctor first about any allergy, skin problem or recent treatment.',
        'symptoms' => ['Dull or tired-looking skin', 'Blackheads and blocked pores', 'Dry or rough skin', 'Tanning and uneven tone'],
        'reasons' => ['Oil and dead skin building up', 'Sun, dust and sweat', 'Harsh soaps or dry weather', 'Stress and poor sleep'],
        'avoid' => [],
        'food_note' => 'None. You can eat and drink normally before and after a facial.',
    ],
    'nail-diseases' => [
        'good_news' => 'Don’t worry. Fungal nail infections can be cured. Nails grow slowly, so a healthy new nail can take several months to a year or more.',
        'symptoms' => ['Yellow, white or brown nails', 'Thick, crumbling or broken nails', 'Nail lifting off the skin below', 'Pain, redness or swelling around the nail'],
        'reasons' => ['Fungal infection, often from sweaty shoes or damp feet', 'Injury or tight shoes', 'Psoriasis and other skin conditions', 'Diabetes or poor circulation, which raise the risk'],
        'avoid' => [],
        'food_note' => 'No food is proven to cause nail infections. If you have diabetes, keeping your blood sugar under control helps healing.',
    ],
    'skin-allergy-treatment' => [
        'good_news' => 'Don’t worry. Most skin allergies settle with treatment and stay under control once the trigger is known. Swelling of the face or trouble breathing is an emergency: go to hospital at once.',
        'symptoms' => ['Itching', 'Red rash or raised, itchy welts', 'Dry, cracked or oozing skin', 'Swelling or burning'],
        'reasons' => ['Soaps, perfume, hair dye or metal jewellery', 'Dust, plants or insect bites', 'Some medicines', 'Certain foods, in some people'],
        'avoid' => ['Any food that has given you a reaction before'],
        'food_note' => 'Peanuts, eggs, milk, fish and prawns are common triggers. If they don’t affect you, there is no need to stop them. Ask the doctor before cutting foods from a child’s diet.',
    ],
    'molluscum-removal' => [
        'good_news' => 'Don’t worry. Molluscum is harmless and nearly always clears completely. It can take many months on its own, and treatment can remove the bumps sooner.',
        'symptoms' => ['Small, smooth, shiny bumps', 'A tiny dip in the centre of each bump', 'Bumps in groups on the body, arms or legs', 'Sometimes itchy, usually not painful'],
        'reasons' => ['A common skin virus, mostly in children', 'Skin contact with someone who has it', 'Shared towels, clothes or toys', 'Scratching, which spreads the bumps'],
        'avoid' => [],
        'food_note' => 'None. Molluscum comes from a virus, not from food. A normal, healthy diet is fine.',
    ],
    'corn-foot-removal' => [
        'good_news' => 'Don’t worry. Corns can be removed, and they are less likely to return once the pressure is taken off. If you have diabetes, don’t cut corns or use corn plasters at home.',
        'symptoms' => ['A small, hard, round lump on the foot or toe', 'Thick skin around it', 'Pain when you press on it or walk'],
        'reasons' => ['Tight or hard shoes', 'Rubbing or pressure on the same spot', 'Walking barefoot on hard ground', 'Foot shape or high heels'],
        'avoid' => [],
        'food_note' => 'None. Corns come from pressure, not from food. Soft, well-fitting shoes help most.',
    ],
    'sebaceous-cyst-removal' => [
        'good_news' => 'Don’t worry. These cysts are nearly always harmless and can be removed with a small procedure. Please don’t squeeze them, as this can cause infection.',
        'symptoms' => ['A round lump under the skin that grows slowly', 'Often moves a little when touched', 'A small dark dot in the centre', 'Redness, pain or pus, if infected'],
        'reasons' => ['A blocked or damaged hair root', 'An old skin injury', 'Acne', 'Family history'],
        'avoid' => [],
        'food_note' => 'None. No food is proven to cause cysts, including oily food.',
    ],
];

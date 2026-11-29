<?php

/*
|--------------------------------------------------------------------------
| Erode Women's Health Life Foundation – site content
|--------------------------------------------------------------------------
| Contact details, services and gallery used across the public website.
| Edit here to change text without touching the Blade templates.
*/

return [

    'name'       => "Erode Women's Health Life Foundation",
    'short_name' => 'EWHLF',
    'tagline'    => 'De-Addiction cum Rehabilitation & Psychiatric Care',
    'tamil_tagline' => 'மகளிர்க்கான பிரத்யோக மறுவாழ்வு மையம்',
    'tamil_blessing' => 'சுகமே சூழ்க',

    'description' => "Erode Women's Health Life Foundation is a women-only de-addiction, rehabilitation and psychiatric care centre in Veerappanchatram, Erode. Safe, private residential care with counselling, therapy and family support.",
    'keywords'    => 'women de-addiction centre Erode, women rehabilitation centre Erode, de addiction centre for women, psychiatric care for women Erode, alcohol de-addiction women Tamil Nadu, Veerappanchatram rehab',

    'phone'        => '9443385738',
    'phone_display'=> '+91 94433 85738',
    'phone_alt'    => '9036213344',
    'phone_alt_display' => '+91 90362 13344',
    'whatsapp'     => '919443385738',
    'email'        => 'erodewomenhealthlifefoundation@gmail.com',
    'address'      => 'No 20/3, Kaliyappa Street, Near Mudhaliar Tea Shop, Trustee Bakery, Veerappanchatram, Erode - 638004, Tamil Nadu',
    'address_short'=> '20/3, Kaliyappa Street, Veerappanchatram, Erode 638004',
    'map_embed'    => 'https://maps.google.com/maps?q=Kaliyappa%20Street%2C%20Veerappanchatram%2C%20Erode%20638004&t=&z=15&ie=UTF8&iwloc=&output=embed',
    'map_link'     => 'https://www.google.com/maps/search/?api=1&query=Erode+Womens+Health+Life+Foundation+Veerappanchatram+Erode',

    'established'  => 2021,
    'licence'      => 'Licence No. 583 – Govt. of Tamil Nadu State Mental Health Authority',
    'hours'        => 'Open 24 × 7 – Admissions & emergency support',

    'social' => [
        'facebook'  => '#',
        'instagram' => '#',
        'youtube'   => '#',
    ],

    /*
    | Services – each gets its own page at /services/{slug}
    */
    'services' => [
        'de-addiction' => [
            'title'   => 'De-Addiction Treatment',
            'tamil'   => 'போதை மீட்பு சிகிச்சை',
            'icon'    => 'fa-hand-holding-heart',
            'image'   => 'gallery/ewhlf-09.jpg',
            'short'   => 'Medically supervised recovery from alcohol, tobacco, drug and substance dependence – exclusively for women.',
            'intro'   => 'Addiction is a disease, not a weakness. Our de-addiction programme gives women a private, safe and judgement-free place to stop using alcohol, tobacco, sleeping pills or other substances under medical supervision.',
            'points'  => [
                'Medically supervised detoxification',
                'Alcohol, tobacco and drug de-addiction',
                'Dependence on sleeping pills and prescription medicines',
                'Withdrawal management with 24 × 7 monitoring',
                'Relapse-prevention planning before discharge',
            ],
        ],
        'rehabilitation' => [
            'title'   => 'Residential Rehabilitation',
            'tamil'   => 'மறுவாழ்வு',
            'icon'    => 'fa-house-medical',
            'image'   => 'gallery/ewhlf-14.jpg',
            'short'   => 'A structured residential programme that rebuilds routine, confidence, health and relationships.',
            'intro'   => 'Recovery continues long after detox. Our residential rehabilitation programme helps every woman rebuild a healthy daily routine, emotional balance and the confidence to return to her family and community.',
            'points'  => [
                'Structured daily schedule in a women-only facility',
                'Yoga, meditation and physical wellness sessions',
                'Life-skill and motivational training',
                'Nutritious home-style meals',
                'Clean, separate beds and hygienic rooms',
            ],
        ],
        'psychiatric-care' => [
            'title'   => 'Psychiatric Care',
            'tamil'   => 'மனநல சிகிச்சை',
            'icon'    => 'fa-brain',
            'image'   => 'gallery/ewhlf-05.jpg',
            'short'   => 'Assessment and care for depression, anxiety, stress and other mental-health conditions in women.',
            'intro'   => 'Many women struggle silently with depression, anxiety or stress, often alongside substance use. Our psychiatric care combines medical assessment, medication management and therapy in a compassionate setting.',
            'points'  => [
                'Psychiatric assessment and review',
                'Care for depression, anxiety and stress',
                'Dual-diagnosis care (addiction with mental illness)',
                'Medication management and monitoring',
                'Licensed by the Tamil Nadu State Mental Health Authority',
            ],
        ],
        'counselling' => [
            'title'   => 'Individual & Family Counselling',
            'tamil'   => 'ஆலோசனை',
            'icon'    => 'fa-comments',
            'image'   => 'gallery/ewhlf-02.jpg',
            'short'   => 'One-to-one, family, grief and depression counselling to heal the mind and strengthen relationships.',
            'intro'   => 'Talking to someone who understands is a powerful first step. Our counsellors work one-to-one with each woman and with her family, so that recovery is supported at home as well.',
            'points'  => [
                'Individual counselling sessions',
                'Family counselling and education',
                'Grief and depression counselling',
                'Group therapy and peer support',
                'Follow-up support after discharge',
            ],
        ],
    ],

    'why_choose' => [
        ['icon' => 'fa-venus',            'title' => 'Exclusively for Women',      'text' => 'A women-only centre that offers complete privacy, dignity and comfort.'],
        ['icon' => 'fa-clock',            'title' => '24 × 7 Care & Monitoring',  'text' => 'Round-the-clock supervision and support during every stage of recovery.'],
        ['icon' => 'fa-shield-heart',     'title' => 'Safe & Hygienic Facility',  'text' => 'Clean rooms, separate beds and a secure, peaceful environment.'],
        ['icon' => 'fa-user-doctor',      'title' => 'Psychiatric Support',       'text' => 'Medical and psychiatric care for addiction and mental-health needs.'],
        ['icon' => 'fa-people-group',     'title' => 'Counselling & Group Therapy','text' => 'Individual, family and peer-support sessions that build lasting change.'],
        ['icon' => 'fa-spa',              'title' => 'Yoga & Meditation',         'text' => 'Daily wellness practices that restore body and mind.'],
        ['icon' => 'fa-bowl-food',        'title' => 'Nutritious Meals',          'text' => 'Healthy, home-style food that supports physical recovery.'],
        ['icon' => 'fa-certificate',      'title' => 'Government Licensed',       'text' => 'Licensed by the Tamil Nadu State Mental Health Authority (Licence No. 583).'],
    ],

    /*
    | Gallery – files live in public/images/gallery.
    | Run "php artisan site:fetch-images" once to download them.
    */
    'gallery' => [
        ['file' => 'ewhlf-01.jpg', 'caption' => 'Govt. licensed centre – Licence No. 583'],
        ['file' => 'ewhlf-02.jpg', 'caption' => 'Counselling room'],
        ['file' => 'ewhlf-03.jpg', 'caption' => 'Ward entrance'],
        ['file' => 'ewhlf-04.jpg', 'caption' => 'Patient room'],
        ['file' => 'ewhlf-05.jpg', 'caption' => 'Care ward'],
        ['file' => 'ewhlf-06.jpg', 'caption' => 'Consultation room'],
        ['file' => 'ewhlf-07.jpg', 'caption' => 'Private room'],
        ['file' => 'ewhlf-08.jpg', 'caption' => 'Bed facility'],
        ['file' => 'ewhlf-09.jpg', 'caption' => 'Clean separate beds'],
        ['file' => 'ewhlf-10.jpg', 'caption' => 'Ward'],
        ['file' => 'ewhlf-11.jpg', 'caption' => 'Bed facility'],
        ['file' => 'ewhlf-12.jpg', 'caption' => 'Facility'],
        ['file' => 'ewhlf-13.jpg', 'caption' => 'Bed facility'],
        ['file' => 'ewhlf-14.jpg', 'caption' => 'Residential ward'],
        ['file' => 'ewhlf-15.jpg', 'caption' => 'Single room'],
        ['file' => 'ewhlf-16.jpg', 'caption' => 'Ward with washbasin'],
    ],

    /*
    | Source URLs for "php artisan site:fetch-images" (Justdial listing photos)
    */
    'gallery_sources' => [
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/tod0s1p7qfn3geb-52d0av006x.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-3o17zghgs5.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-i63j89cixt.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-m6nlpad9d9.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-6zdsom0s7z.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-a276yfq7ha.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-rk8d9o66d5.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-hwd0g6i1pq.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-exahzicwy6.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-clcrtdd150.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-5ys8ztm70f.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-57u9m9n4fw.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-mbp4mavcmg.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-776l3vc1vc.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-941klrlmpp.jpg',
        'https://content.jdmagicbox.com/v2/comp/erode/i6/9999px424.x424.261123160741.w1i6/catalogue/erode-womens-health-life-foundation-de-addiction-cum-rehabilitation-and-psychiatric-care-veerappanchatram-erode-alcohol-de-addiction-centres-1v9tkz4wng.jpg',
    ],
];

<?php

/*
|--------------------------------------------------------------------------
| config/qalqilya.php — إعدادات منصة "اسأل قلقيلية"
|--------------------------------------------------------------------------
| إعدادات مخصصة للمشروع — يُقرأ عبر: config('qalqilya.key')
| مستقبلاً: بعض هذه القيم ستُدار من لوحة الإدارة
*/

return [

    // ── معلومات المنصة ──
    'platform' => [
        'name'          => env('APP_NAME', 'اسأل قلقيلية'),
        'city'          => 'قلقيلية',
        'city_en'       => 'Qalqilya',
        'country'       => 'PS',
        'currency'      => 'ILS',
        'currency_symbol' => '₪',
        'contact_email' => env('MAIL_FROM_ADDRESS', 'info@qalqilya.ps'),
        'whatsapp'      => env('CONTACT_WHATSAPP', ''),
    ],

    // ── حدود الرفع والاستخدام ──
    'upload' => [
        'max_size_kb'      => 2048,                         // 2MB
        'allowed_types'    => ['jpg', 'jpeg', 'png', 'webp'],
        'cv_allowed_types' => ['pdf'],
        'cv_max_size_kb'   => 2048,
    ],

    // ── حدود كل باقة ──
    'plans' => [
        'free' => [
            'label'      => 'المجانية',
            'images'     => 1,
            'jobs'       => 0,
            'analytics'  => false,
            'featured'   => false,
        ],
        'silver' => [
            'label'      => 'الفضية',
            'price'      => 29,
            'images'     => 10,
            'jobs'       => 0,
            'analytics'  => true,
            'featured'   => false,
        ],
        'gold' => [
            'label'      => 'الذهبية',
            'price'      => 59,
            'images'     => 20,
            'jobs'       => 3,
            'analytics'  => true,
            'featured'   => true,
        ],
        'enterprise' => [
            'label'      => 'الشركات',
            'price'      => 149,
            'images'     => 50,
            'jobs'       => PHP_INT_MAX,
            'analytics'  => true,
            'featured'   => true,
        ],
    ],

    // ── المناطق والأحياء في قلقيلية ──
    'areas' => [
        'وسط المدينة',
        'حي الشمال',
        'حي الجنوب',
        'حي الشرق',
        'حي الغرب',
        'حي السلام',
        'حي النزهة',
        'منطقة الصناعية',
        'مخيم قلقيلية',
    ],

    // ── Rate Limiting ──
    'rate_limits' => [
        'search'      => '60,1',    // 60 طلب في الدقيقة
        'review'      => '5,60',    // 5 تقييمات في الساعة
        'ai_chat'     => '20,60',   // 20 رسالة AI في الساعة
        'job_apply'   => '10,60',   // 10 طلبات وظيفة في الساعة
    ],

    // ── إعدادات Pagination ──
    'pagination' => [
        'businesses' => 15,
        'jobs'       => 20,
        'reviews'    => 10,
    ],

    // ── كاش TTL بالثواني ──
    'cache_ttl' => [
        'categories'         => 3600,   // ساعة
        'featured_businesses' => 1800,  // 30 دقيقة
        'home_stats'         => 3600,   // ساعة
        'business_profile'   => 600,    // 10 دقائق
        'search_results'     => 300,    // 5 دقائق
    ],

];

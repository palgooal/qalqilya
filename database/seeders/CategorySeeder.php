<?php

/*
|--------------------------------------------------------------------------
| CategorySeeder — تصنيفات قلقيلية الرئيسية والفرعية
|--------------------------------------------------------------------------
| 10 تصنيفات رئيسية مع فئاتها الفرعية
| مناسبة لطبيعة الأعمال في مدينة قلقيلية
*/

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name_ar' => 'مطاعم ومقاهي',
                'name_en' => 'Restaurants & Cafes',
                'icon'    => '🍽️',
                'color'   => '#ef4444',
                'subs'    => ['مطاعم شعبية', 'كافيهات', 'حلويات ومخابز', 'وجبات سريعة', 'عصائر ومشروبات'],
            ],
            [
                'name_ar' => 'محلات تجارية',
                'name_en' => 'Retail Stores',
                'icon'    => '🏪',
                'color'   => '#3b82f6',
                'subs'    => ['ملابس وأزياء', 'إلكترونيات', 'أدوات منزلية', 'مواد غذائية', 'مستلزمات مكتبية'],
            ],
            [
                'name_ar' => 'خدمات',
                'name_en' => 'Services',
                'icon'    => '🔧',
                'color'   => '#f97316',
                'subs'    => ['تصليح سيارات وميكانيك', 'كهرباء وتمديدات', 'سباكة', 'نجارة وأثاث', 'تنظيف وصيانة'],
            ],
            [
                'name_ar' => 'صحة وطب',
                'name_en' => 'Health & Medical',
                'icon'    => '🏥',
                'color'   => '#22c55e',
                'subs'    => ['عيادات ومراكز طبية', 'صيدليات', 'أطباء أسنان', 'مختبرات طبية', 'بصريات'],
            ],
            [
                'name_ar' => 'تعليم',
                'name_en' => 'Education',
                'icon'    => '🎓',
                'color'   => '#8b5cf6',
                'subs'    => ['مدارس خاصة', 'مراكز تدريس خصوصي', 'مراكز تعليم لغات', 'روضات أطفال', 'مراكز تدريب مهني'],
            ],
            [
                'name_ar' => 'جمال وعناية',
                'name_en' => 'Beauty & Care',
                'icon'    => '💅',
                'color'   => '#ec4899',
                'subs'    => ['صالونات تجميل نسائية', 'صالونات حلاقة رجالية', 'مستحضرات تجميل', 'سبا ومساج'],
            ],
            [
                'name_ar' => 'سيارات',
                'name_en' => 'Automotive',
                'icon'    => '🚗',
                'color'   => '#64748b',
                'subs'    => ['معارض سيارات', 'قطع غيار', 'بنشر وكاوتش', 'غسيل سيارات', 'كاميرات وإكسسوار'],
            ],
            [
                'name_ar' => 'أعمال ومهنيون',
                'name_en' => 'Business & Professionals',
                'icon'    => '💼',
                'color'   => '#0ea5e9',
                'subs'    => ['محاسبة وضرائب', 'محامون ومستشارون قانونيون', 'استشارات أعمال', 'خدمات حكومية', 'بريد وشحن'],
            ],
            [
                'name_ar' => 'تقنية ومعلومات',
                'name_en' => 'Technology & IT',
                'icon'    => '💻',
                'color'   => '#6366f1',
                'subs'    => ['تصليح أجهزة وهواتف', 'برمجة ومواقع', 'شبكات وانترنت', 'كاميرات مراقبة'],
            ],
            [
                'name_ar' => 'مقاولات وبناء',
                'name_en' => 'Construction',
                'icon'    => '🏗️',
                'color'   => '#a16207',
                'subs'    => ['مواد بناء', 'مقاولون عموميون', 'ديكور وتشطيبات', 'تصميم داخلي'],
            ],
        ];

        foreach ($categories as $index => $data) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['name_en'] ?? $data['name_ar'])],
                [
                    'name_ar'    => $data['name_ar'],
                    'name_en'    => $data['name_en'] ?? null,
                    'icon'       => $data['icon'],
                    'color'      => $data['color'],
                    'sort_order' => $index + 1,
                    'is_active'  => true,
                ]
            );

            // الفئات الفرعية
            foreach ($data['subs'] as $subIndex => $subName) {
                SubCategory::firstOrCreate(
                    ['slug' => Str::slug($subName . '-' . ($index + 1))],
                    [
                        'category_id' => $category->id,
                        'name_ar'     => $subName,
                        'sort_order'  => $subIndex + 1,
                        'is_active'   => true,
                    ]
                );
            }
        }

        $total = collect($categories)->sum(fn($c) => count($c['subs']));
        $this->command->info("✅ تم إنشاء " . count($categories) . " تصنيف رئيسي و {$total} فئة فرعية");
    }
}

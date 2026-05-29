<?php

/*
|--------------------------------------------------------------------------
| DatabaseSeeder — نقطة الدخول الرئيسية للـ Seeders
|--------------------------------------------------------------------------
| الترتيب مهم: الأدوار أولاً ← Admin ← التصنيفات
| للتشغيل: php artisan migrate:fresh --seed
*/

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,       // الأدوار والصلاحيات (Spatie Permission)
            AdminUserSeeder::class,  // مستخدم Super Admin افتراضي
            CategorySeeder::class,   // تصنيفات قلقيلية الرئيسية والفرعية
        ]);
    }
}

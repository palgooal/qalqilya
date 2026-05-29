<?php

/*
|--------------------------------------------------------------------------
| AdminUserSeeder — مستخدم Super Admin الافتراضي
|--------------------------------------------------------------------------
| بيانات الدخول:
|   البريد  : admin@qalqilya.ps
|   كلمة المرور : Admin@123456
|
| ⚠️  غيّر كلمة المرور فوراً بعد أول تسجيل دخول!
*/

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@qalqilya.ps'],
            [
                'name'              => 'مشرف المنصة',
                'email'             => 'admin@qalqilya.ps',
                'phone'             => null,
                'password'          => Hash::make('Admin@123456'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );

        // إسناد دور Super Admin
        $admin->assignRole('super_admin');

        $this->command->info('✅ Super Admin: admin@qalqilya.ps / Admin@123456');
        $this->command->warn('⚠️  غيّر كلمة المرور فوراً بعد أول دخول!');
    }
}

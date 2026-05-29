<?php

/*
|--------------------------------------------------------------------------
| RoleSeeder — الأدوار والصلاحيات
|--------------------------------------------------------------------------
| يعتمد على: spatie/laravel-permission
| الأدوار الخمسة حسب هرمية المشروع:
|   super_admin   ← إدارة كاملة للمنصة
|   city_admin    ← مشرف المدينة (اعتماد + إدارة)
|   business_owner ← صاحب منشأة
|   staff         ← موظف داخل منشأة
|   user          ← مستخدم عادي
*/

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // تفريغ الكاش قبل البدء
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── تعريف الصلاحيات ──
        $permissions = [
            // المنصة
            'manage platform',

            // المتاجر
            'view businesses',
            'create business',
            'edit own business',
            'edit any business',
            'approve business',
            'delete business',

            // الوظائف
            'view jobs',
            'create job',
            'edit own job',
            'edit any job',
            'delete job',

            // التقييمات
            'write review',
            'reply review',
            'moderate reviews',

            // المستخدمون
            'manage users',

            // التصنيفات
            'manage categories',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── تعريف الأدوار وربطها بالصلاحيات ──
        $roles = [
            'super_admin' => $permissions, // كل الصلاحيات

            'city_admin' => [
                'view businesses', 'edit any business', 'approve business', 'delete business',
                'view jobs', 'edit any job', 'delete job',
                'moderate reviews',
                'manage users',
                'manage categories',
            ],

            'business_owner' => [
                'view businesses', 'create business', 'edit own business',
                'view jobs', 'create job', 'edit own job',
                'reply review',
            ],

            'staff' => [
                'view businesses', 'edit own business',
                'view jobs',
                'reply review',
            ],

            'user' => [
                'view businesses',
                'view jobs',
                'write review',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }

        $this->command->info('✅ تم إنشاء 5 أدوار و ' . count($permissions) . ' صلاحية');
    }
}

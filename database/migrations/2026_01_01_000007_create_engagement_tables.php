<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول التفاعل والتحليلات
|--------------------------------------------------------------------------
| page_views — تسجيل مشاهدات الصفحات وإجراءات المستخدمين
| favorites  — المتاجر المحفوظة في مفضلة المستخدم
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── سجل المشاهدات والإجراءات ──
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();

            // Polymorphic — يمكن ربطه بمتجر أو وظيفة مستقبلاً
            $table->string('viewable_type', 100);
            $table->unsignedBigInteger('viewable_id');

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 300)->nullable();

            // نوع الإجراء المسجّل
            $table->enum('action', [
                'view',
                'phone_click',
                'whatsapp_click',
                'website_click',
                'map_click',
            ])->default('view');

            $table->timestamp('viewed_at')->useCurrent();

            $table->index(['viewable_type', 'viewable_id']);
            $table->index('viewed_at');
            $table->index('action');
        });

        // ── المفضلة ──
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();

            // مستخدم واحد = متجر واحد في المفضلة
            $table->unique(['user_id', 'business_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('page_views');
    }
};

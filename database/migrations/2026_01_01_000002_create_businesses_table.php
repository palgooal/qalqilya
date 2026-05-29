<?php

/*
|--------------------------------------------------------------------------
| Migration: جدول المتاجر والمنشآت (الجوهر)
|--------------------------------------------------------------------------
| الجدول الأساسي في المشروع — يحتوي على كل بيانات المنشأة
| ملاحظات:
|   - rating_avg و reviews_count مخزنة مباشرة لتجنب JOIN عند كل query
|   - FULLTEXT index للبحث النصي السريع
|   - status افتراضي 'pending' — يعتمده Admin قبل الظهور
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            // ── المفاتيح الأساسية ──
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('sub_category_id')->nullable()->constrained('sub_categories')->nullOnDelete();

            // ── الهوية ──
            $table->string('name_ar', 150);
            $table->string('name_en', 150)->nullable();
            $table->string('slug', 170)->unique();

            // ── الوصف ──
            $table->text('description')->nullable();
            $table->text('description_ai')->nullable();   // وصف مولّد بالذكاء الاصطناعي

            // ── معلومات الاتصال ──
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('website', 255)->nullable();

            // ── الموقع الجغرافي ──
            $table->string('address', 255)->nullable();
            $table->string('area', 100)->nullable();
            $table->string('city', 100)->default('قلقيلية');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('google_maps_url', 500)->nullable();

            // ── الوسائط ──
            $table->string('cover_image', 255)->nullable();
            $table->string('logo', 255)->nullable();

            // ── التقييم (محسوب ومخزن لأداء أفضل) ──
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('views_count')->default(0);

            // ── الحالة والترويج ──
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->string('rejection_reason', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('featured_until')->nullable();

            // ── الباقة ──
            $table->enum('plan', ['free', 'silver', 'gold', 'enterprise'])->default('free');
            $table->timestamp('plan_expires_at')->nullable();

            // ── SEO ──
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 160)->nullable();

            // ── روابط التواصل الاجتماعي ──
            $table->string('facebook_url', 255)->nullable();
            $table->string('instagram_url', 255)->nullable();

            // ── التوقيتات وإدارة الاعتماد ──
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            // ── Indexes للاستعلامات الشائعة ──
            $table->index('slug');
            $table->index('owner_id');
            $table->index(['status', 'category_id']);
            $table->index(['is_featured', 'status']);
            $table->index(['latitude', 'longitude']);
            $table->index(['status', 'category_id', 'rating_avg', 'is_featured'], 'idx_search_filter');
        });

        // FULLTEXT للبحث النصي (يُضاف بعد إنشاء الجدول)
        \DB::statement('ALTER TABLE businesses ADD FULLTEXT idx_fulltext_search (name_ar, name_en, description, area)');
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};

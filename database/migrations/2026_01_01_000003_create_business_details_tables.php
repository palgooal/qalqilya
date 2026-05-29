<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول تفاصيل المتجر
|--------------------------------------------------------------------------
| business_hours   — ساعات العمل (7 أيام لكل متجر)
| business_gallery — معرض صور المتجر
| tags             — الوسوم
| business_tag     — جدول الربط (many-to-many)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── ساعات العمل ──
        Schema::create('business_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            // 0=أحد, 1=اثنين, 2=ثلاثاء, 3=أربعاء, 4=خميس, 5=جمعة, 6=سبت
            $table->unsignedTinyInteger('day_of_week');
            $table->boolean('is_open')->default(true);
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->boolean('has_break')->default(false);
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->string('notes', 100)->nullable();   // "قد يتغير في رمضان"

            // متجر واحد — يوم واحد = سجل واحد فقط
            $table->unique(['business_id', 'day_of_week']);
        });

        // ── معرض الصور ──
        Schema::create('business_gallery', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('caption', 200)->nullable();
            $table->smallInteger('sort_order')->default(0);
            $table->boolean('is_cover')->default(false);
            $table->timestamp('created_at')->nullable();

            $table->index(['business_id', 'sort_order']);
        });

        // ── الوسوم ──
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 50)->unique();
            $table->string('slug', 60)->unique();
        });

        // ── جدول الربط: متجر ↔ وسم ──
        Schema::create('business_tag', function (Blueprint $table) {
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['business_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_tag');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('business_gallery');
        Schema::dropIfExists('business_hours');
    }
};

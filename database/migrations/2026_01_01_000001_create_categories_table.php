<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول التصنيفات
|--------------------------------------------------------------------------
| categories      — التصنيفات الرئيسية (مطاعم، خدمات، صحة...)
| sub_categories  — التصنيفات الفرعية
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 100);
            $table->string('name_en', 100)->nullable();
            $table->string('slug', 120)->unique();
            $table->text('description_ar')->nullable();
            $table->string('icon', 50)->nullable();       // emoji أو class icon
            $table->string('image', 255)->nullable();
            $table->string('color', 7)->nullable();       // HEX مثل #3b82f6
            $table->smallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name_ar', 100);
            $table->string('name_en', 100)->nullable();
            $table->string('slug', 120)->unique();
            $table->smallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_categories');
        Schema::dropIfExists('categories');
    }
};

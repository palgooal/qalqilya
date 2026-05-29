<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول التقييمات والمراجعات
|--------------------------------------------------------------------------
| reviews        — تقييم المستخدم للمتجر (واحد فقط لكل مستخدم/متجر)
| review_replies — رد صاحب المتجر (رد واحد فقط لكل تقييم)
| review_reports — الإبلاغ عن تقييم مسيء
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── التقييمات ──
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');        // 1-5 فقط
            $table->text('comment')->nullable();
            $table->boolean('is_hidden')->default(false);
            $table->string('hidden_reason', 200)->nullable();
            $table->unsignedTinyInteger('reports_count')->default(0);
            $table->timestamps();

            // مستخدم واحد = تقييم واحد لكل متجر
            $table->unique(['user_id', 'business_id']);
            $table->index(['business_id', 'rating']);
            $table->index('is_hidden');
        });

        // ── ردود أصحاب المتاجر ──
        Schema::create('review_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // صاحب المتجر
            $table->text('reply');
            $table->timestamps();

            // رد واحد فقط لكل تقييم
            $table->unique('review_id');
        });

        // ── البلاغات ──
        Schema::create('review_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('reason', ['spam', 'fake', 'offensive', 'wrong']);
            $table->string('notes', 300)->nullable();
            $table->timestamp('created_at')->nullable();

            // مستخدم واحد = بلاغ واحد لكل تقييم
            $table->unique(['user_id', 'review_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_reports');
        Schema::dropIfExists('review_replies');
        Schema::dropIfExists('reviews');
    }
};

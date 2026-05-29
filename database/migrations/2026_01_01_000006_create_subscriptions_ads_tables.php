<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول التسييل
|--------------------------------------------------------------------------
| subscriptions  — اشتراكات باقات المتاجر (Free/Silver/Gold/Enterprise)
| advertisements — الإعلانات المدفوعة في الموقع
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── الاشتراكات ──
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();

            $table->enum('plan', ['free', 'silver', 'gold', 'enterprise']);
            $table->decimal('price_paid', 8, 2)->nullable();
            $table->string('currency', 5)->default('ILS');
            $table->string('payment_method', 50)->nullable();  // stripe, manual, paypal
            $table->string('payment_ref', 100)->nullable();    // مرجع الدفع الخارجي

            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();          // NULL = مجاني للأبد

            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason', 300)->nullable();

            // Admin الذي أضاف الاشتراك يدوياً
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['business_id', 'status']);
            $table->index('ends_at');
        });

        // ── الإعلانات ──
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title', 100);
            $table->string('image', 255)->nullable();
            $table->string('link_url', 300)->nullable();

            // موضع الإعلان في الصفحة
            $table->enum('placement', ['hero', 'sidebar', 'category_top', 'search_top']);
            $table->tinyInteger('priority')->default(5);      // كلما أقل = أعلى ظهوراً

            $table->timestamp('starts_at');
            $table->timestamp('ends_at');

            // إحصائيات الأداء
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);

            $table->enum('status', ['active', 'paused', 'expired'])->default('active');
            $table->decimal('price_paid', 8, 2)->nullable();

            $table->timestamps();

            $table->index(['placement', 'status']);
            $table->index(['starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisements');
        Schema::dropIfExists('subscriptions');
    }
};

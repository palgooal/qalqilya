<?php

/*
|--------------------------------------------------------------------------
| Migration: جداول الوظائف
|--------------------------------------------------------------------------
| job_listings     — إعلانات الوظائف المنشورة من المتاجر
|                   (مسمى مختلف عن jobs لتجنب التعارض مع جدول Queue)
| job_applications — طلبات التقديم من المستخدمين
|
| ملاحظة: Laravel يستخدم جدول "jobs" لـ Queue Worker
|         لذا نسمي جدولنا "job_listings"
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── إعلانات الوظائف ──
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();

            $table->string('title', 150);
            $table->string('department', 100)->nullable();
            $table->longText('description');
            $table->text('requirements')->nullable();

            $table->enum('job_type', ['full_time', 'part_time', 'freelance', 'internship'])->default('full_time');
            $table->enum('experience', ['entry', 'junior', 'mid', 'senior', 'any'])->default('any');

            $table->decimal('salary_min', 8, 2)->nullable();
            $table->decimal('salary_max', 8, 2)->nullable();
            $table->boolean('salary_negotiable')->default(true);
            $table->string('salary_currency', 5)->default('ILS');

            $table->enum('apply_via', ['form', 'whatsapp', 'email', 'external'])->default('form');
            $table->string('apply_url', 300)->nullable();
            $table->string('apply_whatsapp', 20)->nullable();
            $table->string('apply_email', 150)->nullable();

            $table->tinyInteger('positions_count')->default(1);
            $table->date('expires_at');
            $table->enum('status', ['active', 'closed', 'draft'])->default('active');
            $table->boolean('is_featured')->default(false);

            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('applications_count')->default(0);

            $table->timestamps();

            $table->index('business_id');
            $table->index(['status', 'expires_at']);
            $table->index('job_type');
        });

        // FULLTEXT خارج Schema::create حتى يعمل بعد اكتمال إنشاء الجدول
        DB::statement('ALTER TABLE job_listings ADD FULLTEXT idx_jobs_search (title, description)');

        // ── طلبات التقديم ──
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name', 100);
            $table->string('email', 150)->nullable();
            $table->string('phone', 20);
            $table->text('cover_letter')->nullable();
            $table->string('cv_path', 255)->nullable();

            $table->enum('status', ['new', 'read', 'shortlisted', 'rejected'])->default('new');
            $table->text('employer_notes')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'job_id']);
            $table->index(['job_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_listings');
    }
};

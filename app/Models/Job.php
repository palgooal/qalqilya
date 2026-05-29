<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    // اسم الجدول مختلف لتجنب التعارض مع جدول Queue الخاص بـ Laravel
    protected $table = 'job_listings';

    protected $fillable = [
        'business_id', 'title', 'department', 'description', 'requirements',
        'job_type', 'experience',
        'salary_min', 'salary_max', 'salary_negotiable', 'salary_currency',
        'apply_via', 'apply_url', 'apply_whatsapp', 'apply_email',
        'positions_count', 'expires_at', 'status', 'is_featured',
        'views_count', 'applications_count',
    ];

    protected $casts = [
        'salary_negotiable' => 'boolean',
        'is_featured'       => 'boolean',
        'expires_at'        => 'date',
        'views_count'       => 'integer',
        'applications_count'=> 'integer',
    ];

    // ── Scopes ──

    /** الوظائف النشطة وغير المنتهية */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('expires_at', '>=', now()->toDateString());
    }

    public function scopeNotExpired($query)
    {
        return $query->where('expires_at', '>=', now()->toDateString());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ── العلاقات ──

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    // ── Helpers ──

    /** تسمية نوع الدوام بالعربية */
    public function getJobTypeLabelAttribute(): string
    {
        return [
            'full_time'  => 'دوام كامل',
            'part_time'  => 'دوام جزئي',
            'freelance'  => 'عمل حر',
            'internship' => 'تدريب',
        ][$this->job_type] ?? $this->job_type;
    }

    /** هل الوظيفة ستنتهي خلال 3 أيام؟ */
    public function isExpiringSoon(): bool
    {
        return now()->diffInDays($this->expires_at, false) <= 3;
    }
}

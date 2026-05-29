<?php

/*
|--------------------------------------------------------------------------
| Business Model — نموذج المتجر/المنشأة
|--------------------------------------------------------------------------
| الـ Model الأساسي في المشروع
| يشمل: Scopes للحالات، isOpenNow()، العلاقات الكاملة
*/

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Business extends Model
{
    use HasSlug, SoftDeletes;

    protected $fillable = [
        'owner_id', 'category_id', 'sub_category_id',
        'name_ar', 'name_en', 'slug',
        'description', 'description_ai',
        'phone', 'whatsapp', 'email', 'website',
        'address', 'area', 'city', 'latitude', 'longitude', 'google_maps_url',
        'cover_image', 'logo',
        'rating_avg', 'reviews_count', 'views_count',
        'status', 'rejection_reason', 'is_featured', 'is_verified', 'featured_until',
        'plan', 'plan_expires_at',
        'meta_title', 'meta_description',
        'facebook_url', 'instagram_url',
        'approved_at', 'approved_by',
    ];

    protected $casts = [
        'is_featured'     => 'boolean',
        'is_verified'     => 'boolean',
        'rating_avg'      => 'float',
        'reviews_count'   => 'integer',
        'views_count'     => 'integer',
        'latitude'        => 'float',
        'longitude'       => 'float',
        'featured_until'  => 'datetime',
        'plan_expires_at' => 'datetime',
        'approved_at'     => 'datetime',
    ];

    // ── Slug ──
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_ar')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(160);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Scopes ──

    /** المتاجر المعتمدة فقط */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /** المتاجر المميزة */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                     ->where(fn($q) =>
                         $q->whereNull('featured_until')
                           ->orWhere('featured_until', '>', now())
                     );
    }

    /** المتاجر المفتوحة الآن (يعتمد على business_hours) */
    public function scopeOpenNow($query)
    {
        $today     = (int) now()->format('w');    // 0=أحد
        $timeNow   = now()->format('H:i:s');

        return $query->whereHas('hours', function ($q) use ($today, $timeNow) {
            $q->where('day_of_week', $today)
              ->where('is_open', true)
              ->where('open_time', '<=', $timeNow)
              ->where('close_time', '>=', $timeNow);
        });
    }

    // ── Helper: هل المتجر مفتوح الآن؟ ──
    public function isOpenNow(): bool
    {
        if (!$this->relationLoaded('hours')) {
            return false;
        }

        $today   = (int) now()->format('w');
        $timeNow = now()->format('H:i:s');

        $todayHour = $this->hours->firstWhere('day_of_week', $today);

        if (!$todayHour || !$todayHour->is_open) {
            return false;
        }

        return $todayHour->open_time  <= $timeNow
            && $todayHour->close_time >= $timeNow;
    }

    // ── Helper: تسمية الباقة ──
    public function getPlanLabelAttribute(): string
    {
        return config("qalqilya.plans.{$this->plan}.label", $this->plan);
    }

    // ── العلاقات ──

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function hours(): HasMany
    {
        return $this->hasMany(BusinessHour::class)->orderBy('day_of_week');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(BusinessGallery::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class)
                    ->where('status', 'active')
                    ->latest();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'business_tag');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}

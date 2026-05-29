<?php

/*
|--------------------------------------------------------------------------
| User Model
|--------------------------------------------------------------------------
| يشمل:
|   - HasRoles (Spatie Permission) للأدوار والصلاحيات
|   - SoftDeletes
|   - العلاقات: businesses, reviews, jobApplications, favorites
*/

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Scopes ──

    /** المستخدمون النشطون فقط */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ── العلاقات ──

    /** المتاجر التي يملكها المستخدم */
    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class, 'owner_id');
    }

    /** التقييمات التي كتبها المستخدم */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** طلبات التقديم للوظائف */
    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /** المتاجر المحفوظة في المفضلة */
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'favorites')
                    ->withTimestamps();
    }

    // ── Helpers ──

    /** هل المستخدم صاحب منشأة؟ */
    public function isOwner(): bool
    {
        return $this->hasRole(['business_owner', 'staff']);
    }

    /** هل المستخدم مشرف؟ */
    public function isAdmin(): bool
    {
        return $this->hasRole(['super_admin', 'city_admin']);
    }
}

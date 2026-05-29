<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessGallery extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'business_id', 'image_path', 'thumbnail_path',
        'caption', 'sort_order', 'is_cover', 'created_at',
    ];

    protected $casts = [
        'is_cover'   => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    public $timestamps = false;

    protected $fillable = ['name_ar', 'slug'];

    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'business_tag');
    }
}

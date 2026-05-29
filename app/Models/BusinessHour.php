<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessHour extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'business_id', 'day_of_week', 'is_open',
        'open_time', 'close_time',
        'has_break', 'break_start', 'break_end', 'notes',
    ];

    protected $casts = [
        'is_open'   => 'boolean',
        'has_break' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /** اسم اليوم بالعربية */
    public function getDayNameAttribute(): string
    {
        return ['الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت'][$this->day_of_week] ?? '';
    }
}

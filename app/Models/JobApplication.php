<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    protected $fillable = [
        'job_id', 'user_id', 'name', 'email', 'phone',
        'cover_letter', 'cv_path', 'status', 'employer_notes', 'ip_address',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'new'         => 'جديد',
            'read'        => 'تمت القراءة',
            'shortlisted' => 'مختار',
            'rejected'    => 'مرفوض',
        ][$this->status] ?? $this->status;
    }
}

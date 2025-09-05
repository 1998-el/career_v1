<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_title',
        'company',
        'industry',
        'employment_type',
        'start_date',
        'end_date',
        'description',
        'achievements',
        'technologies',
        'location',
        'is_current',
        'contact_person',
        'contact_email',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'achievements' => 'array',
        'technologies' => 'array',
        'is_current' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDurationAttribute()
    {
        $start = $this->start_date;
        $end = $this->end_date ?? now();

        return $start->diffInMonths($end);
    }

    public function getDurationInYearsAttribute()
    {
        return round($this->duration / 12, 1);
    }
}

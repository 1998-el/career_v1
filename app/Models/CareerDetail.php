<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_job_title',
        'current_company',
        'years_of_experience',
        'industry',
        'skills',
        'education_level',
        'certifications',
        'preferred_job_types',
        'salary_expectation',
        'location_preference',
        'remote_work_preference',
        'career_goals',
        'resume_path',
        'portfolio_url',
    ];

    protected $casts = [
        'skills' => 'array',
        'certifications' => 'array',
        'preferred_job_types' => 'array',
        'salary_expectation' => 'integer',
        'years_of_experience' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

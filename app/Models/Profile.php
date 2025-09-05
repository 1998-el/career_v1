<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'birth_date',
        'phone',
        'location',
        'bio',
        'linkedin_url',
        'portfolio_url',
        'current_position',
        'current_company',
        'years_experience',
        'skills',
        'languages',
        'education',
        'certifications',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'skills' => 'array',
            'languages' => 'array',
            'education' => 'array',
            'certifications' => 'array',
        ];
    }

    /**
     * Get the user that owns the profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'technologies',
        'role',
        'start_date',
        'end_date',
        'project_type',
        'demo_url',
        'code_url',
        'images',
        'client_company',
        'challenges',
        'solutions',
        'is_featured',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'technologies' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDurationAttribute()
    {
        if (!$this->start_date) return null;

        $start = $this->start_date;
        $end = $this->end_date ?? now();

        return $start->diffInDays($end);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumnus extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'user_id',
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'graduation_year',
        'degree_program',
        'current_company',
        'job_title',
        'bio',
        'linkedin_url',
        'location',
        'employment_status',
        'is_public',
        'email_verified_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'email_verified_at' => 'datetime',
        'is_public' => 'boolean',
    ];

    protected $hidden = [
        'email_verified_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function engagements(): HasMany
    {
        return $this->hasMany(Engagement::class, 'alumni_id');
    }

    public function eventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'alumni_id');
    }

    public function fullName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeByGraduationYear($query, string $year)
    {
        return $query->where('graduation_year', $year);
    }

    public function scopeByProgram($query, string $program)
    {
        return $query->where('degree_program', $program);
    }

    public function scopeEmployed($query)
    {
        return $query->where('employment_status', 'employed');
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'LIKE', "%{$search}%")
              ->orWhere('last_name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('current_company', 'LIKE', "%{$search}%")
              ->orWhere('job_title', 'LIKE', "%{$search}%");
        });
    }
}

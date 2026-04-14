<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'start_date',
        'end_date',
        'location',
        'virtual_link',
        'is_virtual',
        'max_attendees',
        'registration_fee',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_virtual' => 'boolean',
        'is_active' => 'boolean',
        'registration_fee' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(EventRegistration::class)->where('status', 'attended');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now())->active();
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function isFull(): bool
    {
        if (!$this->max_attendees) {
            return false;
        }
        return $this->registrations()->whereIn('status', ['registered', 'attended'])->count() >= $this->max_attendees;
    }

    public function availableSpots(): ?int
    {
        if (!$this->max_attendees) {
            return null;
        }
        return $this->max_attendees - $this->registrations()->whereIn('status', ['registered', 'attended'])->count();
    }
}

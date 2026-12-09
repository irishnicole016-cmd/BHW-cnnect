<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends Model
{
    protected $fillable = [
        'household_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'birth_date',
        'sex',
        'civil_status',
        'contact_number',
        'address',
        'occupation',
        'emergency_contact',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    // A resident belongs to one household
    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    // A resident can have many health visits
    public function healthVisits(): HasMany
    {
        return $this->hasMany(HealthVisit::class);
    }

    // A resident can have many vaccination records
    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    // A resident can have many follow-ups
    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    // A resident can have many home visits
    public function homeVisits(): HasMany
    {
        return $this->hasMany(HomeVisit::class);
    }
}

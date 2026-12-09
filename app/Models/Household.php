<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Household extends Model
{
    protected $fillable = [
        'household_number',
        'household_head',
        'address',
        'purok',
        'barangay',
        'contact_number',
        'notes',
    ];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}

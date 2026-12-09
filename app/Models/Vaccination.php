<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    protected $fillable = [
        'resident_id',
        'vaccine_category',
        'vaccine_name',
        'dose',
        'vaccination_date',
        'next_dose_date',
        'batch_number',
        'administered_by',
        'health_facility',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'vaccination_date' => 'date',
            'next_dose_date' => 'date',
        ];
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}

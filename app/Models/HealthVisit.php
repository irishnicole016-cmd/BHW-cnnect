<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthVisit extends Model
{
    protected $fillable = [
        'resident_id',
        'user_id',
        'visit_date',
        'visit_type',
        'reason_for_visit',
        'observations',
        'action_taken',
        'referred',
        'referral_facility',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'referred' => 'boolean',
        ];
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

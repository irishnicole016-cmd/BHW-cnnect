<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    protected $fillable = [
        'resident_id',
        'user_id',
        'follow_up_date',
        'purpose',
        'instructions',
        'status',
        'completed_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'completed_date' => 'date',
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

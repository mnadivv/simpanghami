<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetectiveAttempt extends Model
{
    protected $table = 'detective_attempts';

    protected $fillable = ['user_id', 'detective_case_id', 'verdict', 'finding', 'score', 'completed_at'];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(DetectiveCase::class, 'detective_case_id');
    }
}

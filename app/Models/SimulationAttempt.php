<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimulationAttempt extends Model
{
    protected $table = 'simulation_attempts';

    protected $fillable = ['user_id', 'mission_id', 'current_scenario_id', 'score', 'status', 'started_at', 'completed_at'];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }

    public function currentScenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class, 'current_scenario_id');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'simulation_attempt_id');
    }
}

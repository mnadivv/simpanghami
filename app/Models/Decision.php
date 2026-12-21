<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Decision extends Model
{
    protected $table = 'decisions';

    protected $fillable = ['simulation_attempt_id', 'scenario_id', 'choice_id', 'evidence_id', 'confidence_level', 'action_score', 'evidence_score', 'step_number'];

    protected function casts(): array
    {
        return [
            'confidence_level' => 'integer',
            'action_score' => 'boolean',
            'evidence_score' => 'boolean',
            'step_number' => 'integer',
        ];
    }

    public function simulationAttempt(): BelongsTo
    {
        return $this->belongsTo(SimulationAttempt::class, 'simulation_attempt_id');
    }

    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class, 'scenario_id');
    }

    public function choice(): BelongsTo
    {
        return $this->belongsTo(Choice::class, 'choice_id');
    }

    public function evidence(): BelongsTo
    {
        return $this->belongsTo(Evidence::class, 'evidence_id');
    }
}

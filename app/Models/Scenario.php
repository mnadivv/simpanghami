<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scenario extends Model
{
    protected $table = 'scenarios';

    protected $fillable = ['mission_id', 'competency_id', 'title', 'content', 'media', 'is_start', 'is_end'];

    protected function casts(): array
    {
        return [
            'is_start' => 'boolean',
            'is_end' => 'boolean',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competency_id');
    }

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class, 'scenario_id');
    }

    public function incomingChoices(): HasMany
    {
        return $this->hasMany(Choice::class, 'next_scenario_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'scenario_id');
    }

    public function currentAttempts(): HasMany
    {
        return $this->hasMany(SimulationAttempt::class, 'current_scenario_id');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'scenario_id');
    }
}

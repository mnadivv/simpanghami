<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    protected $table = 'missions';

    protected $fillable = ['competency_id', 'title', 'description', 'thumbnail', 'difficulty', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competency_id');
    }

    public function scenarios(): HasMany
    {
        return $this->hasMany(Scenario::class, 'mission_id');
    }

    public function simulationAttempts(): HasMany
    {
        return $this->hasMany(SimulationAttempt::class, 'mission_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class, 'mission_id');
    }
}

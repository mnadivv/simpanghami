<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasSimpanghamiRelations
{
    public function simulationAttempts(): HasMany
    {
        return $this->hasMany(SimulationAttempt::class, 'user_id');
    }

    public function detectiveAttempts(): HasMany
    {
        return $this->hasMany(DetectiveAttempt::class, 'user_id');
    }

    public function assessmentAttempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class, 'user_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class, 'user_id');
    }
}

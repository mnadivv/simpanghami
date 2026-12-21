<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Choice extends Model
{
    protected $table = 'choices';

    protected $fillable = ['scenario_id', 'next_scenario_id', 'choice_text', 'is_correct', 'consequence', 'explanation'];

    protected $hidden = ['is_correct', 'explanation', 'consequence', 'next_scenario_id'];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class, 'scenario_id');
    }

    public function nextScenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class, 'next_scenario_id');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'choice_id');
    }
}

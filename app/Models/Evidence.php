<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = ['scenario_id', 'evidence_text', 'is_correct', 'explanation'];

    protected $hidden = ['is_correct', 'explanation'];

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

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'evidence_id');
    }
}

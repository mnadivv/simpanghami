<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetectiveTool extends Model
{
    protected $table = 'detective_tools';

    protected $fillable = ['detective_case_id', 'name', 'prompt', 'input_type', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(DetectiveCase::class, 'detective_case_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(DetectiveToolOption::class)->orderBy('sort_order')->orderBy('id');
    }
}

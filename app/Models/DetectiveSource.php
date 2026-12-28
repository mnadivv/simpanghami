<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetectiveSource extends Model
{
    protected $table = 'detective_sources';

    protected $fillable = ['detective_case_id', 'match_pattern', 'title', 'body', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(DetectiveCase::class, 'detective_case_id');
    }
}

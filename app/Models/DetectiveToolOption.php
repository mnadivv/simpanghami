<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetectiveToolOption extends Model
{
    protected $table = 'detective_tool_options';

    protected $fillable = ['detective_tool_id', 'match_pattern', 'result', 'is_fallback', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_fallback' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(DetectiveTool::class, 'detective_tool_id');
    }
}

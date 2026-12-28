<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetectiveChatReply extends Model
{
    protected $table = 'detective_chat_replies';

    protected $fillable = ['detective_chat_id', 'match_pattern', 'answer', 'is_fallback', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_fallback' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(DetectiveChat::class, 'detective_chat_id');
    }
}

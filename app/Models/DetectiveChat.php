<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetectiveChat extends Model
{
    protected $table = 'detective_chats';

    protected $fillable = ['detective_case_id', 'contact'];

    public function case(): BelongsTo
    {
        return $this->belongsTo(DetectiveCase::class, 'detective_case_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(DetectiveChatReply::class)->orderBy('sort_order')->orderBy('id');
    }
}

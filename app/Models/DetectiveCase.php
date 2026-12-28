<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetectiveCase extends Model
{
    protected $table = 'detective_cases';

    protected $fillable = [
        'slug',
        'title',
        'message',
        'image',
        'correct_verdict',
        'finding_pattern',
        'finding_options',
        'question',
        'explanation',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'finding_options' => 'array',
        ];
    }

    public function sources(): HasMany
    {
        return $this->hasMany(DetectiveSource::class);
    }

    public function tools(): HasMany
    {
        return $this->hasMany(DetectiveTool::class);
    }

    public function chat(): HasOne
    {
        return $this->hasOne(DetectiveChat::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(DetectiveAttempt::class);
    }
}

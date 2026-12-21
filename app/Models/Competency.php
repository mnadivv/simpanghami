<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competency extends Model
{
    protected $table = 'competencies';

    protected $fillable = ['name', 'description'];

    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class, 'competency_id');
    }

    public function scenarios(): HasMany
    {
        return $this->hasMany(Scenario::class, 'competency_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'competency_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class, 'competency_id');
    }
}

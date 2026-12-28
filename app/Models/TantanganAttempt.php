<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TantanganAttempt extends Model
{
    protected $table = 'tantangan_attempts';

    protected $fillable = ['user_id', 'submission', 'initial_correct', 'follow_correct', 'confident_errors'];

    public static function recentFor(User $user): array
    {
        return self::query()->where('user_id', $user->getKey())->latest('id')->limit(5)
            ->get()->map(fn ($row) => [
                'when' => $row->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i'),
                'initial' => (int) $row->initial_correct,
                'follow' => (int) $row->follow_correct,
                'errors' => (int) $row->confident_errors,
            ])->all();
    }
}

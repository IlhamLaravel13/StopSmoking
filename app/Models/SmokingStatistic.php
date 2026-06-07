<?php

namespace App\Models;

use Database\Factories\SmokingStatisticFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'total_detections', 'total_duration_minutes', 'period', 'period_date'])]
class SmokingStatistic extends Model
{
    /** @use HasFactory<SmokingStatisticFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'period_date' => 'date',
        ];
    }
}

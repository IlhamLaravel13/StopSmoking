<?php

namespace App\Models;

use Database\Factories\DetectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'detected_object', 'confidence', 'screenshot_path', 'duration_seconds', 'detected_at'])]
class Detection extends Model
{
    /** @use HasFactory<DetectionFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'detected_at' => 'datetime',
            'confidence' => 'decimal:2',
        ];
    }
}

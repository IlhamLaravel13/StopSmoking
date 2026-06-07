<?php

namespace App\Models;

use Database\Factories\WarningLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'detection_id', 'warning_type', 'action_taken'])]
class WarningLog extends Model
{
    /** @use HasFactory<WarningLogFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detection(): BelongsTo
    {
        return $this->belongsTo(Detection::class);
    }
}

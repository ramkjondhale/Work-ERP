<?php

namespace App\Models;

use App\Enums\ApprovalAction;
use App\Enums\ApprovalLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalHistory extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'level',
        'action',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'level' => ApprovalLevel::class,
            'action' => ApprovalAction::class,
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

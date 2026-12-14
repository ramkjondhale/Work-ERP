<?php

namespace App\Models;

use App\Enums\ApprovalAction;
use App\Enums\ApprovalLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskApproval extends Model
{
    /** @use HasFactory<\Database\Factories\TaskApprovalFactory> */
    use HasFactory;

    protected $fillable = [
        'task_id',
        'approver_id',
        'level',
        'action',
        'comment'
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

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const STATUSES = ['TODO', 'IN_PROGRESS', 'DONE', 'OVERDUE', 'CLOSED'];
    protected $fillable = ['project_id', 'title', 'description', 'status', 'priority', 'estimated_minutes', 'actual_seconds', 'timer_started_at', 'due_date', 'assigned_user_id'];
    protected $casts = ['due_date' => 'date:Y-m-d', 'estimated_minutes' => 'integer', 'actual_seconds' => 'integer', 'timer_started_at' => 'datetime'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}

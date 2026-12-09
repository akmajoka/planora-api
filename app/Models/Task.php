<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const STATUSES = ['TODO', 'IN_PROGRESS', 'DONE', 'OVERDUE', 'CLOSED'];
    protected $fillable = ['project_id', 'title', 'description', 'status', 'priority', 'due_date', 'assigned_user_id'];
    protected $casts = ['due_date' => 'date:Y-m-d'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}

<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function changeStatus(Task $task, User $actor, string $status): Task
    {
        $admin = $actor->role === 'admin';
        if (!$admin && $task->assigned_user_id !== $actor->id) {
            throw new AuthorizationException();
        }
        if (!$admin && !in_array($status, ['IN_PROGRESS', 'DONE'], true)) {
            throw new AuthorizationException('Users may only set IN_PROGRESS or DONE.');
        }
        if (!$admin && $task->status === 'OVERDUE' && $status === 'IN_PROGRESS') {
            throw ValidationException::withMessages(['status' => ['Overdue tasks cannot return to IN_PROGRESS.']]);
        }
        if ($status === 'CLOSED' && (!$admin || $task->status !== 'OVERDUE')) {
            throw new AuthorizationException('Only Admins may close overdue tasks.');
        }
        $task->update(['status' => $status]);
        return $task->load(['project:id,name', 'assignee:id,name,email']);
    }
}

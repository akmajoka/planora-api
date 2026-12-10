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

    public function startTimer(Task $task, User $actor): Task
    {
        $this->authorizeTask($task, $actor);
        if ($task->timer_started_at) {
            throw ValidationException::withMessages(['timer' => ['This task timer is already running.']]);
        }
        $task->update(['timer_started_at' => now()]);
        return $task->load(['project:id,name', 'assignee:id,name,email']);
    }

    public function stopTimer(Task $task, User $actor): Task
    {
        $this->authorizeTask($task, $actor);
        if (!$task->timer_started_at) {
            throw ValidationException::withMessages(['timer' => ['This task timer is not running.']]);
        }
        $seconds = max(1, (int) $task->timer_started_at->diffInSeconds(now()));
        $task->update([
            'actual_seconds' => $task->actual_seconds + $seconds,
            'timer_started_at' => null,
        ]);
        return $task->load(['project:id,name', 'assignee:id,name,email']);
    }

    private function authorizeTask(Task $task, User $actor): void
    {
        if ($actor->role !== 'admin' && (int) $task->assigned_user_id !== (int) $actor->id) {
            throw new AuthorizationException();
        }
    }
}

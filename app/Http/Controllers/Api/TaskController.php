<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tasks = Task::with(['project:id,name', 'assignee:id,name,email'])
            ->when($request->user()->role !== 'admin', fn ($q) => $q->where('assigned_user_id', $request->user()->id))
            ->when($request->query('project_id'), fn ($q, $id) => $q->where('project_id', $id))
            ->latest()->get();
        return response()->json(['data' => $tasks]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id', 'title' => 'required|string|max:180',
            'description' => 'required|string', 'priority' => ['required', Rule::in(['LOW', 'MEDIUM', 'HIGH'])],
            'estimated_minutes' => 'nullable|integer|min:1|max:100000',
            'due_date' => 'required|date', 'assigned_user_id' => 'required|exists:users,id',
        ]);
        $project = Project::findOrFail($data['project_id']);
        $project->members()->syncWithoutDetaching([$data['assigned_user_id']]);
        return response()->json(['data' => Task::create($data)->load(['project:id,name', 'assignee:id,name,email'])], 201);
    }

    public function update(Request $request, Task $task, TaskService $service): JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Task::STATUSES)]]);
        return response()->json(['data' => $service->changeStatus($task, $request->user(), $data['status'])]);
    }

    public function updateDetails(Request $request, Task $task): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id', 'title' => 'required|string|max:180',
            'description' => 'required|string', 'priority' => ['required', Rule::in(['LOW', 'MEDIUM', 'HIGH'])],
            'estimated_minutes' => 'nullable|integer|min:1|max:100000',
            'due_date' => 'required|date', 'assigned_user_id' => 'required|exists:users,id',
        ]);
        $project = Project::findOrFail($data['project_id']);
        $project->members()->syncWithoutDetaching([$data['assigned_user_id']]);
        $task->update($data);
        return response()->json(['data' => $task->load(['project:id,name', 'assignee:id,name,email'])]);
    }

    public function startTimer(Request $request, Task $task, TaskService $service): JsonResponse
    {
        return response()->json(['data' => $service->startTimer($task, $request->user())]);
    }

    public function stopTimer(Request $request, Task $task, TaskService $service): JsonResponse
    {
        return response()->json(['data' => $service->stopTimer($task, $request->user())]);
    }
}

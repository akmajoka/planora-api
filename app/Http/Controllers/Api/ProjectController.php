<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projects = Project::query()
            ->when($request->user()->role !== 'admin', fn ($q) => $q->whereHas('tasks', fn ($t) => $t->where('assigned_user_id', $request->user()->id)))
            ->withCount('tasks')->with('creator:id,name')->latest()->get();
        return response()->json(['data' => $projects]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => 'required|string|max:180', 'description' => 'nullable|string', 'member_ids' => 'array', 'member_ids.*' => 'integer|exists:users,id']);
        $project = Project::create(['name' => $data['name'], 'description' => $data['description'] ?? null, 'created_by' => $request->user()->id]);
        $project->members()->sync($data['member_ids'] ?? []);
        return response()->json(['data' => $project->load('members:id,name,email')], 201);
    }

    public function show(Request $request, Project $project): JsonResponse
    {
        abort_if($request->user()->role !== 'admin' && !$project->tasks()->where('assigned_user_id', $request->user()->id)->exists(), 403);
        $project->load(['tasks.assignee:id,name,email', 'creator:id,name']);
        if ($request->user()->role !== 'admin') {
            $project->setRelation('tasks', $project->tasks->where('assigned_user_id', $request->user()->id)->values());
        }
        return response()->json(['data' => $project]);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate(['name' => 'sometimes|required|string|max:180', 'description' => 'nullable|string']);
        $project->update($data);
        return response()->json(['data' => $project->fresh()->load('members:id,name,email')]);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();
        return response()->json(['message' => 'Project deleted.']);
    }
}

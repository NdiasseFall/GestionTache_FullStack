<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // ── GET /api/tasks ────────────────────────────────────
    public function index(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 10);
        $limit = max(1, min($limit, 50));

        $tasks = Task::select('id', 'title', 'description', 'status', 'deadline', 'created_at')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->simplePaginate($limit);

        return response()->json($tasks)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    // ── POST /api/tasks ───────────────────────────────────
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:todo,in_progress,done',
            'deadline' => 'required|date|after_or_equal:today',
        ]);
        $task = Task::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);
        return response()->json($task, 201);
    }
    // ── GET /api/tasks/{task} ─────────────────────────────
    public function show(Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        return response()->json($task->load('user'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    // ── PUT /api/tasks/{task} ─────────────────────────────
    public function update(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:todo,in_progress,done',
            'deadline' => 'sometimes|date',
        ]);
        $task->update($validated);
        return response()->json($task);
    }
    // ── DELETE /api/tasks/{task} ──────────────────────────
    public function destroy(Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        $task->delete();
        return response()->json(['message' => 'Tâche supprimée avec succès']);
    }
    // ── Vérification propriétaire ─────────────────────────
    private function authorizeTask(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }
    }
}
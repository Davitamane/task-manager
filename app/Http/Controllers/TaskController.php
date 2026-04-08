<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'created_at');
        $direction = $request->query('dir', 'desc');

        if (! in_array($sort, ['created_at', 'due_date'], true)) {
            $sort = 'created_at';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $tasksQuery = Task::query();

        if ($request->boolean('due')) {
            $tasksQuery->whereDate('due_date', '<', now()->toDateString());
        }

        $tasks = $tasksQuery
            ->orderBy($sort, $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact('tasks', 'sort', 'direction'));
    }

    public function create(): View
    {
        return view('create');
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $task = Task::create([
            'title' => [
                'en' => $data['title']['en'],
                'ka' => $data['title']['ka'] ?? null,
            ],
            'description' => [
                'en' => $data['description']['en'] ?? null,
                'ka' => $data['description']['ka'] ?? null,
            ],
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect('/dashboard/' . $task->id)->with('status', __('app.status.task_created'));
    }

    public function show(Task $task): View
    {
        return view('task', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('task-edit', compact('task'));
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $data = $request->validated();

        $task->update([
            'title' => [
                'en' => $data['title']['en'],
                'ka' => $data['title']['ka'] ?? data_get($task->title, 'ka'),
            ],
            'description' => [
                'en' => $data['description']['en'] ?? null,
                'ka' => $data['description']['ka'] ?? data_get($task->description, 'ka'),
            ],
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect('/dashboard/' . $task->id)->with('status', __('app.status.task_updated'));
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('dashboard')->with('status', __('app.status.task_deleted'));
    }

    public function deleteOld(): RedirectResponse
    {
        $deletedCount = Task::query()
            ->whereDate('due_date', '<', now()->toDateString())
            ->delete();

        return redirect()->route('dashboard')->with(
            'status',
            __('app.status.old_tasks_deleted', ['count' => $deletedCount])
        );
    }
}

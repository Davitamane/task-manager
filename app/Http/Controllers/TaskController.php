<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()->latest()->get();

        return view('dashboard', compact('tasks'));
    }

    public function create(): View
    {
        return view('create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title.en' => ['required', 'string', 'max:255'],
            'description.en' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task = Task::create([
            'title' => ['en' => $data['title']['en']],
            'description' => ['en' => $data['description']['en'] ?? null],
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect('/dashboard/' . $task->id)->with('status', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        return view('task', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('task-edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'title.en' => ['required', 'string', 'max:255'],
            'description.en' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update([
            'title' => ['en' => $data['title']['en']],
            'description' => ['en' => $data['description']['en'] ?? null],
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect('/dashboard/' . $task->id)->with('status', 'Task updated successfully.');
    }
}

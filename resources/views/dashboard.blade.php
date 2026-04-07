@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Dashboard</h1>
            <p class="text-sm text-gray-600">All tasks in one place.</p>
        </div>
        <a href="{{ url('/create') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white">
            Create New Task
        </a>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Task</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Due Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($tasks ?? [] as $task)
                    <tr>
                        <td class="px-4 py-3">{{ data_get($task->title, app()->getLocale(), $task->title) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ optional($task->due_date)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ url('/dashboard/' . $task->id) }}" class="text-blue-700 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-sm text-gray-600">
                            No tasks yet. Create your first one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

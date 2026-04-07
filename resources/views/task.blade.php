@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Task Details</h1>
        @if (isset($task))
            <a href="{{ url('/dashboard/' . $task->id . '/edit') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white">
                Edit Task
            </a>
        @endif
    </div>

    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4">
            <h2 class="mb-1 text-sm font-medium text-gray-600">Title</h2>
            <p class="text-lg">{{ data_get($task ?? null, 'title.' . app()->getLocale(), data_get($task ?? null, 'title')) }}</p>
        </div>

        <div class="mb-4">
            <h2 class="mb-1 text-sm font-medium text-gray-600">Description</h2>
            <p class="whitespace-pre-wrap">{{ data_get($task ?? null, 'description.' . app()->getLocale(), data_get($task ?? null, 'description')) }}</p>
        </div>

        <div>
            <h2 class="mb-1 text-sm font-medium text-gray-600">Due Date</h2>
            <p>{{ optional(data_get($task ?? null, 'due_date'))->format('Y-m-d') }}</p>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow">
        <h1 class="mb-1 text-2xl font-semibold">Edit Task</h1>
        <p class="mb-6 text-sm text-gray-600">Update task details below.</p>

        @if (isset($task))
            <form method="POST" action="{{ url('/dashboard/' . $task->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="title_en" class="mb-1 block text-sm font-medium">Title (EN)</label>
                    <input id="title_en" name="title[en]" type="text"
                        value="{{ old('title.en', data_get($task, 'title.en')) }}"
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label for="description_en" class="mb-1 block text-sm font-medium">Description (EN)</label>
                    <textarea id="description_en" name="description[en]" rows="5"
                        class="w-full rounded border border-gray-300 px-3 py-2">{{ old('description.en', data_get($task, 'description.en')) }}</textarea>
                </div>

                <div>
                    <label for="due_date" class="mb-1 block text-sm font-medium">Due Date</label>
                    <input id="due_date" name="due_date" type="date"
                        value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}"
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <button type="submit" class="rounded bg-gray-900 px-4 py-2 font-medium text-white">
                    Save Changes
                </button>
            </form>
        @else
            <p class="text-sm text-red-600">Task not found.</p>
        @endif
    </div>
@endsection

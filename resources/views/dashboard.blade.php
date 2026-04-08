@extends('layouts.app')

@section('title', __('app.dashboard.title'))

@section('content')
    <div class="mb-7 flex items-center justify-between">
        <div>
            <h1 class="text-[40px] font-bold uppercase tracking-[-0.5px] text-[#2f3640]">{{ __('app.dashboard.title') }}</h1>
        </div>
        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('tasks.delete-old') }}">
                @csrf
                <button type="submit"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-[10px] border border-[#4e8fe7] px-6 py-2 text-[13px] font-semibold uppercase tracking-[0.6px] text-[#4e8fe7]">
                    {{ __('app.dashboard.delete_old_tasks') }}
                </button>
            </form>
            <a href="{{ url('/create') }}"
                class="inline-flex items-center gap-2 rounded-[10px] bg-[#4e8fe7] px-6 py-2 text-[13px] font-semibold uppercase tracking-[0.6px] text-white">
                <img src="{{ asset('images/plus-circle.svg') }}" alt="" aria-hidden="true" class="h-[14px] w-[14px]">
                {{ __('app.dashboard.add_task') }}
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-[8px]">
        <table class="w-full border-separate border-spacing-y-0 text-[14px] text-[#6c7480]">
            <thead>
                <tr class="text-left text-[18px] font-semibold text-[#2f3640]">
                    <th class="border-b border-[#dde1e7] pb-4 pr-4">{{ __('app.dashboard.table.task_name') }}</th>
                    <th class="border-b border-[#dde1e7] pb-4 pr-4">{{ __('app.dashboard.table.description') }}</th>
                    <th class="border-b border-[#dde1e7] pb-4 pr-4">
                        <div class="flex items-center gap-1">
                            <span>{{ __('app.dashboard.table.created_at') }}</span>
                            <div class="flex flex-col gap-0 leading-none">
                                <a
                                    href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'created_at', 'dir' => 'asc'])) }}"
                                    class="block p-0 {{ ($sort ?? 'created_at') === 'created_at' && ($direction ?? 'desc') === 'asc' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }}"
                                >
                                    <img src="{{ asset('images/arrowUp.svg') }}" alt="{{ __('app.dashboard.sort.created_at_asc') }}" class="h-[10px] w-[10px]">
                                </a>
                                <a
                                    href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'created_at', 'dir' => 'desc'])) }}"
                                    class="block p-0 {{ ($sort ?? 'created_at') === 'created_at' && ($direction ?? 'desc') === 'desc' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }}"
                                >
                                    <img src="{{ asset('images/arrowDown.svg') }}" alt="{{ __('app.dashboard.sort.created_at_desc') }}" class="h-[10px] w-[10px]">
                                </a>
                            </div>
                        </div>
                    </th>
                    <th class="border-b border-[#dde1e7] pb-4 pr-4">
                        <div class="flex items-center gap-1">
                            <span>{{ __('app.dashboard.table.due_date') }}</span>
                            <div class="flex flex-col gap-0 leading-none">
                                <a
                                    href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'due_date', 'dir' => 'asc'])) }}"
                                    class="block p-0 {{ ($sort ?? 'created_at') === 'due_date' && ($direction ?? 'desc') === 'asc' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }}"
                                >
                                    <img src="{{ asset('images/arrowUp.svg') }}" alt="{{ __('app.dashboard.sort.due_date_asc') }}" class="h-[10px] w-[10px]">
                                </a>
                                <a
                                    href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'due_date', 'dir' => 'desc'])) }}"
                                    class="block p-0 {{ ($sort ?? 'created_at') === 'due_date' && ($direction ?? 'desc') === 'desc' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }}"
                                >
                                    <img src="{{ asset('images/arrowDown.svg') }}" alt="{{ __('app.dashboard.sort.due_date_desc') }}" class="h-[10px] w-[10px]">
                                </a>
                            </div>
                        </div>
                    </th>
                    <th class="border-b border-[#dde1e7] pb-4">{{ __('app.dashboard.table.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks ?? [] as $task)
                    <tr class="text-[14px] text-[#6c7480]">
                        <td class="py-5 pr-4">
                            {{ data_get($task->title, app()->getLocale(), $task->title) }}
                        </td>
                        <td class="max-w-[380px] truncate py-5 pr-4">
                            {{ data_get($task->description, app()->getLocale(), $task->description) }}
                        </td>
                        <td class="py-5 pr-4">
                            {{ optional($task->created_at)->format('d/m/Y') }}
                        </td>
                        <td class="py-5 pr-4 {{ optional($task->due_date)->lt(today()) ? 'text-red-500' : '' }}">
                            {{ optional($task->due_date)->format('d/m/Y') }}
                        </td>
                        <td class="py-5">
                            <div class="flex items-center gap-5 text-[14px] text-[#2f3640]">
                                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer underline hover:text-[#4e8fe7]">{{ __('app.dashboard.actions.delete') }}</button>
                                </form>
                                <a href="{{ route('tasks.edit', $task->id) }}" class="underline hover:text-[#4e8fe7]">{{ __('app.dashboard.actions.edit') }}</a>
                                <a href="{{ route('tasks.show', $task->id) }}" class="underline hover:text-[#4e8fe7]">{{ __('app.dashboard.actions.show') }}</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-sm text-[#7b828d]">
                            {{ __('app.dashboard.empty') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($tasks, 'links'))
        <div class="mt-10 flex justify-center">
            {{ $tasks->onEachSide(1)->links('components.pagination.numeric') }}
        </div>
    @endif
@endsection

@extends('layouts.app')

@section('title', __('app.task.details_title'))

@section('content')
    <div class="mb-10 flex flex-wrap items-start justify-between gap-4 pl-12">
        <h1 class="max-w-[780px] text-[30px] font-bold uppercase leading-[1.2] tracking-[-0.3px] text-[#2f3640]">
            {{ data_get($task ?? null, 'title.' . app()->getLocale(), data_get($task ?? null, 'title')) }}
        </h1>
        @if (isset($task))
            <a
                href="{{ url('/dashboard/' . $task->id . '/edit') }}"
                class="inline-flex items-center rounded-[11px] border border-[#b7d5f7] px-6 py-2 text-[13px] font-semibold uppercase tracking-[0.6px] text-[#4e8fe7] transition hover:border-[#4e8fe7]"
            >
                {{ __('app.task.edit_task') }}
            </a>
        @endif
    </div>

    <section class="max-w-[900px] pl-10">
        <div class="mb-10">
            <h2 class="mb-2 text-[15px] text-[#7a828c]">{{ __('app.task.description') }}</h2>
            <p class="max-w-[860px] pt-5 text-[18px] leading-[1.5] text-[#2f3640]">
                {{ ltrim((string) data_get($task ?? null, 'description.' . app()->getLocale(), data_get($task ?? null, 'description'))) }}
            </p>
        </div>

        <div class="flex flex-wrap items-start gap-x-16 gap-y-6">
            <div>
                <h2 class="mb-2 text-[15px] text-[#7a828c]">{{ __('app.task.created_date') }}</h2>
                <p class="text-sm leading-none text-[#2f3640]">{{ optional(data_get($task ?? null, 'created_at'))->format('d/m/y') }}</p>
            </div>
            <div>
                <h2 class="mb-2 text-[15px] text-[#7a828c]">{{ __('app.task.due_date') }}</h2>
                <p class="text-sm leading-none text-[#2f3640]">{{ optional(data_get($task ?? null, 'due_date'))->format('d/m/y') }}</p>
            </div>
        </div>
    </section>
@endsection

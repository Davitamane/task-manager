@extends('layouts.app')

@section('title', __('app.edit.title'))

@section('content')
    <div class="mx-auto max-w-[740px] px-2 pt-3">
        <h1 class="mb-10 text-center text-[44px] font-bold uppercase tracking-[-0.5px] text-[#2f3640]">
            {{ __('app.edit.title') }}
        </h1>

        @if (isset($task))
            @if ($errors->any())
                <div class="mb-6 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ __('app.create.validation_error') }}
                </div>
            @endif

            <form method="POST" action="{{ url('/dashboard/' . $task->id) }}" novalidate class="mx-auto max-w-[500px] space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <input id="title_en" name="title[en]" type="text"
                        value="{{ old('title.en', data_get($task, 'title.en')) }}"
                        placeholder="{{ __('app.create.placeholders.title_en') }}"
                        class="h-[54px] w-full rounded-[10px] border bg-[#f5f6f9] px-5 text-[16px] text-[#2f3640] placeholder:text-[#9aa1ab] focus:outline-none @error('title.en') border-red-500 focus:border-red-500 @else border-[#e3e8ef] focus:border-[#9bc3f3] @enderror">
                    @error('title.en')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input id="title_ka" name="title[ka]" type="text"
                        value="{{ old('title.ka', data_get($task, 'title.ka')) }}"
                        placeholder="{{ __('app.create.placeholders.title_ka') }}"
                        class="h-[54px] w-full rounded-[10px] border bg-[#f5f6f9] px-5 text-[16px] text-[#2f3640] placeholder:text-[#9aa1ab] focus:outline-none @error('title.ka') border-red-500 focus:border-red-500 @else border-[#e3e8ef] focus:border-[#9bc3f3] @enderror">
                    @error('title.ka')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <textarea id="description_en" name="description[en]" rows="5"
                        placeholder="{{ __('app.create.placeholders.description_en') }}"
                        class="w-full rounded-[10px] border bg-[#f5f6f9] px-5 py-4 text-[16px] text-[#2f3640] placeholder:text-[#9aa1ab] focus:outline-none @error('description.en') border-red-500 focus:border-red-500 @else border-[#e3e8ef] focus:border-[#9bc3f3] @enderror">{{ old('description.en', data_get($task, 'description.en')) }}</textarea>
                    @error('description.en')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <textarea id="description_ka" name="description[ka]" rows="5"
                        placeholder="{{ __('app.create.placeholders.description_ka') }}"
                        class="w-full rounded-[10px] border bg-[#f5f6f9] px-5 py-4 text-[16px] text-[#2f3640] placeholder:text-[#9aa1ab] focus:outline-none @error('description.ka') border-red-500 focus:border-red-500 @else border-[#e3e8ef] focus:border-[#9bc3f3] @enderror">{{ old('description.ka', data_get($task, 'description.ka')) }}</textarea>
                    @error('description.ka')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input id="due_date" name="due_date" type="date"
                        value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}"
                        class="h-[54px] w-full rounded-[10px] border bg-[#f5f6f9] px-5 text-[16px] text-[#2f3640] focus:outline-none @error('due_date') border-red-500 focus:border-red-500 @else border-[#9bc3f3] focus:border-[#9bc3f3] @enderror">
                    @error('due_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="h-[54px] w-full rounded-[10px] bg-[#4e8fe7] text-[15px] font-semibold uppercase tracking-[0.7px] text-white transition hover:bg-[#3d7fda]">
                    {{ __('app.edit.submit') }}
                </button>
            </form>
        @else
            <p class="text-sm text-red-600">{{ __('app.task.not_found') }}</p>
        @endif
    </div>
@endsection

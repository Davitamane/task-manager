@extends('layouts.app')

@section('title', __('app.profile.title'))

@section('content')
    <div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow">
        <h1 class="mb-1 text-2xl font-semibold">{{ __('app.profile.title') }}</h1>
        <p class="mb-6 text-sm text-gray-600">{{ __('app.profile.subtitle') }}</p>

        <form method="POST" action="{{ url('/profile') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1 block text-sm font-medium">{{ __('app.profile.name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name ?? '') }}"
                    class="w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">{{ __('app.profile.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                    class="w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label for="avatar" class="mb-1 block text-sm font-medium">{{ __('app.profile.avatar') }}</label>
                <input id="avatar" name="avatar" type="file" accept="image/*"
                    class="w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <button type="submit" class="rounded bg-gray-900 px-4 py-2 font-medium text-white">
                {{ __('app.profile.submit') }}
            </button>
        </form>
    </div>
@endsection

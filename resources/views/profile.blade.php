@extends('layouts.app')

@section('title', __('app.profile.title'))

@section('content')
    <div class="mx-auto max-w-[940px] rounded-[10px] bg-[#f7f8fa] px-6 py-10 lg:px-12">
        <h1 class="mb-8 text-center text-[38px] font-semibold tracking-[0.04em] text-[#2e3742]">
            {{ __('app.profile.title') }}
        </h1>

        <form method="POST" action="{{ url('/profile') }}" enctype="multipart/form-data" class="mx-auto max-w-[500px]">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label for="email" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.06em] text-[#8a93a0]">
                        {{ __('app.profile.email') }}
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                        class="h-[46px] w-full rounded-[9px] border border-[#e8edf3] bg-[#f2f5f9] px-4 text-[14px] text-[#2e3742] outline-none transition focus:border-[#9eb0c6]">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <h2 class="mt-9 mb-4 text-center text-[20px] font-semibold tracking-[0.03em] text-[#2e3742]">
                {{ __('app.profile.change_password') }}
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="current_password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.06em] text-[#8a93a0]">
                        {{ __('app.profile.current_password') }}
                    </label>
                    <input id="current_password" name="current_password" type="password"
                        class="h-[46px] w-full rounded-[9px] border border-[#e8edf3] bg-[#f2f5f9] px-4 text-[14px] text-[#2e3742] outline-none transition focus:border-[#9eb0c6]">
                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.06em] text-[#8a93a0]">
                        {{ __('app.profile.new_password') }}
                    </label>
                    <input id="password" name="password" type="password"
                        class="h-[46px] w-full rounded-[9px] border border-[#e8edf3] bg-[#f2f5f9] px-4 text-[14px] text-[#2e3742] outline-none transition focus:border-[#9eb0c6]">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.06em] text-[#8a93a0]">
                        {{ __('app.profile.retype_password') }}
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="h-[46px] w-full rounded-[9px] border border-[#e8edf3] bg-[#f2f5f9] px-4 text-[14px] text-[#2e3742] outline-none transition focus:border-[#9eb0c6]">
                </div>
            </div>

            <h2 class="mt-9 mb-4 text-center text-[20px] font-semibold tracking-[0.03em] text-[#2e3742]">
                {{ __('app.profile.change_photos') }}
            </h2>

            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="h-[68px] w-[68px] overflow-hidden rounded-full bg-[#dfe5ec]">
                        <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}"
                            alt="{{ __('app.profile.avatar') }}"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none'; this.parentElement.classList.add('flex','items-center','justify-center','font-semibold','text-[#5f6875]'); this.parentElement.textContent='U';">
                    </div>
                    <label for="avatar"
                        class="inline-flex h-[40px] cursor-pointer items-center justify-center rounded-[10px] border border-[#9ec1e5] px-7 text-[13px] font-semibold uppercase tracking-[0.03em] text-[#3f8ad8] transition hover:bg-[#edf5ff]">
                        {{ __('app.profile.upload_profile') }}
                    </label>
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden">
                    <button type="button" class="text-[13px] font-semibold uppercase tracking-[0.03em] text-[#727a85]">
                        {{ __('app.profile.delete') }}
                    </button>
                </div>
                @error('avatar')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex items-center gap-4">
                    @if (auth()->user()?->cover)
                        <img src="{{ asset('storage/' . auth()->user()->cover) }}" alt="{{ __('app.profile.upload_cover') }}"
                            class="h-[68px] w-[68px] rounded-[8px] object-cover">
                    @else
                        <div class="h-[68px] w-[68px] overflow-hidden rounded-[8px] bg-[#e6ebf2]"></div>
                    @endif
                    <label for="cover"
                        class="inline-flex h-[40px] cursor-pointer items-center justify-center rounded-[10px] border border-[#9ec1e5] px-8 text-[13px] font-semibold uppercase tracking-[0.03em] text-[#3f8ad8] transition hover:bg-[#edf5ff]">
                        {{ __('app.profile.upload_cover') }}
                    </label>
                    <input id="cover" name="cover" type="file" accept="image/*" class="hidden">
                    <button type="button" class="text-[13px] font-semibold uppercase tracking-[0.03em] text-[#727a85]">
                        {{ __('app.profile.delete') }}
                    </button>
                </div>
                @error('cover')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="mt-10 h-[52px] w-full rounded-[10px] bg-[#4f9cf8] text-[15px] font-semibold uppercase tracking-[0.03em] text-white transition hover:bg-[#458dde]">
                {{ __('app.profile.change') }}
            </button>
        </form>
    </div>
@endsection

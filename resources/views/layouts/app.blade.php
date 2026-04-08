<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('app.title'))</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-white text-[#2e3742]">
    <div class="mx-auto flex min-h-screen max-w-[1360px] gap-6 px-5 py-4 lg:px-6">
        <aside class="flex w-[156px] shrink-0 flex-col items-center rounded-[10px] bg-[#F6F8FA] py-5">
            <div class="mb-10 h-12 w-12 overflow-hidden rounded-full bg-[#d9dde3]">
                <img
                    src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}"
                    alt="{{ __('app.nav.avatar_alt') }}"
                    class="h-full w-full object-cover"
                    onerror="this.style.display='none'; this.parentElement.classList.add('flex','items-center','justify-center','text-[#5f6875]','font-semibold'); this.parentElement.textContent='U';"
                >
            </div>

            <nav class="flex w-full flex-1 flex-col gap-3 px-3 text-[14px] text-[#4d5562]">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 rounded-md px-1 py-1.5 font-semibold transition {{ request()->routeIs('dashboard') && !request()->has('due') ? 'bg-[#E5E7EB] text-[#2e3742]' : 'text-[#4d5562] hover:bg-[#E5E7EB] hover:text-[#2e3742]' }}">
                    <img src="{{ asset('images/tasks.svg') }}" alt="" aria-hidden="true" class="h-[22px] w-[22px] shrink-0">
                    <span>{{ __('app.nav.my_tasks') }}</span>
                </a>
                <a href="{{ route('dashboard', ['due' => 1]) }}"
                    class="flex items-center gap-2 rounded-md px-1 py-1.5 font-semibold transition {{ request()->routeIs('dashboard') && request()->has('due') ? 'bg-[#E5E7EB] text-[#2e3742]' : 'text-[#4d5562] hover:bg-[#E5E7EB] hover:text-[#2e3742]' }}">
                    <img src="{{ asset('images/oldTasks.svg') }}" alt="" aria-hidden="true" class="h-[22px] w-[22px] shrink-0">
                    <span>{{ __('app.nav.due_tasks') }}</span>
                </a>
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-2 rounded-md px-1 py-1.5 font-semibold transition {{ request()->routeIs('profile.*') ? 'bg-[#E5E7EB] text-[#2e3742]' : 'text-[#4d5562] hover:bg-[#E5E7EB] hover:text-[#2e3742]' }}">
                    <img src="{{ asset('images/profile.svg') }}" alt="" aria-hidden="true" class="h-[22px] w-[22px] shrink-0">
                    <span>{{ __('app.nav.profile') }}</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="w-full px-2">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2 rounded-md px-1 py-1.5 text-[14px] font-semibold text-[#4d5562] transition hover:text-[#2e3742]">
                    <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M10 8l-4 4 4 4"></path>
                        <path d="M6 12h10"></path>
                        <path d="M16 5h3v14h-3"></path>
                    </svg>
                    <span>{{ __('app.nav.logout') }}</span>
                </button>
            </form>
        </aside>

        <main class="relative flex-1 py-6">
            @if (session('status'))
                <div class="mb-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')

            <div class="absolute bottom-5 right-0 flex items-center gap-2 text-[11px] text-[#6f7680]">
                <form method="POST" action="{{ route('locale.switch') }}">
                    @csrf
                    <input type="hidden" name="locale" value="en">
                    <button type="submit"
                        class="rounded-md px-3 py-1.5 transition {{ app()->getLocale() === 'en' ? 'bg-[#e7ebf0] text-[#2e3742]' : 'hover:bg-[#e7ebf0] hover:text-[#2e3742]' }}">
                        {{ __('login.english') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('locale.switch') }}">
                    @csrf
                    <input type="hidden" name="locale" value="ka">
                    <button type="submit"
                        class="rounded-md px-3 py-1.5 transition {{ app()->getLocale() === 'ka' ? 'bg-[#e7ebf0] text-[#2e3742]' : 'hover:bg-[#e7ebf0] hover:text-[#2e3742]' }}">
                        {{ __('login.georgian') }}
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

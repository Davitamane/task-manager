<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="h-screen w-screen overflow-hidden bg-[#efefef] text-[#2e3742]">
    <div class="grid h-full w-full grid-cols-1 bg-[#f4f4f4] p-8 lg:grid-cols-[1.05fr_1fr]">
            <div class="relative min-h-[220px] overflow-hidden bg-[#f5e6dd] lg:min-h-full">
                <img src="{{ asset('images/login-pattern.png') }}" alt="Login pattern" class="h-full w-full object-cover">
            </div>

            <div class="flex items-center justify-center bg-[#f4f4f4] px-4 py-8 sm:px-10 sm:py-14">
                <div class="w-full max-w-[420px]">
                    <div class="mb-1 flex items-center justify-between">
                        <h1 class="text-3xl font-bold tracking-[0.3px] sm:text-[38px]">{{ __('login.title') }}</h1>
                        <img src="{{ asset('images/smiley.svg') }}" alt="" aria-hidden="true" class="mr-2 h-[34px] w-[42px]">
                    </div>
                    <p class="mb-7 text-sm text-[#6b6f75]">{{ __('login.subtitle') }}</p>

                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-3.5">
                        @csrf
                        <div>
                            <input id="email" name="email" type="email" placeholder="{{ __('login.email') }}" value="{{ old('email') }}" required autofocus
                                class="h-12 w-full rounded-[10px] border bg-[#e8eaed] px-3.5 text-sm outline-none transition focus:bg-[#f4f7fc] {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-transparent focus:border-[#5794e5]' }}">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="relative">
                            <input id="password" name="password" type="password" placeholder="{{ __('login.password') }}" required
                                class="h-12 w-full rounded-[10px] border bg-[#e8eaed] px-3.5 pr-11 text-sm outline-none transition focus:bg-[#f4f7fc] {{ $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-500/20' : 'border-transparent focus:border-[#5794e5]' }}">
                            <button id="toggle-password" type="button" aria-label="Toggle password visibility" aria-pressed="false"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 rounded p-0.5 text-[#2f363d] transition hover:opacity-75 focus:outline-none focus:ring-2 focus:ring-[#5794e5]/50">
                                <img src="{{ asset('images/eye.svg') }}" alt="" aria-hidden="true" class="h-4 w-4">
                            </button>
                        </div>
                        @error('password')
                            <p class="-mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="mt-1.5 h-12 w-full rounded-[10px] bg-[#4a96ed] text-[13px] font-bold tracking-[1.6px] text-white transition hover:bg-[#3d86d8]">
                            {{ __('login.submit') }}
                        </button>
                    </form>

                    <div class="mt-16 flex justify-center gap-2 text-xs text-[#7b8189] sm:mt-[74px]">
                        <form method="POST" action="{{ route('locale.switch') }}">
                            @csrf
                            <input type="hidden" name="locale" value="en">
                            <button type="submit"
                                class="rounded-md px-3 py-1.5 transition {{ app()->getLocale() === 'en' ? 'bg-[#ececec] text-[#3e4752]' : 'hover:bg-[#ececec] hover:text-[#3e4752]' }}">
                                {{ __('login.english') }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('locale.switch') }}">
                            @csrf
                            <input type="hidden" name="locale" value="ka">
                            <button type="submit"
                                class="rounded-md px-3 py-1.5 transition {{ app()->getLocale() === 'ka' ? 'bg-[#ececec] text-[#3e4752]' : 'hover:bg-[#ececec] hover:text-[#3e4752]' }}">
                                {{ __('login.georgian') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
    </div>
    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('toggle-password');

        if (passwordInput && togglePasswordButton) {
            togglePasswordButton.addEventListener('click', () => {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                togglePasswordButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                togglePasswordButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Hide password' : 'Show password'
                );
            });
        }
    </script>
</body>
</html>

<x-guest-layout>
    <div class="mb-6">
        <h1 class="shop-heading text-3xl font-semibold text-[color:var(--brand)]">Đăng nhập</h1>
        <p class="mt-2 text-sm text-[color:var(--text-muted)]">Dùng tài khoản của bạn để tiếp tục mua sắm.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mật khẩu')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="border border-[color:var(--line-soft)] text-[color:var(--brand)] focus:ring-0" name="remember">
                <span class="ms-2 text-sm text-[color:var(--text-muted)]">{{ __('Ghi nhớ tôi') }}</span>
            </label>
        </div>

        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                @if (Route::has('password.request'))
                    <a class="text-sm text-[color:var(--brand)] underline underline-offset-2 hover:no-underline focus:outline-none" href="{{ route('password.request') }}">
                        {{ __('Quên mật khẩu?') }}
                    </a>
                @endif

                <x-primary-button>
                    {{ __('Đăng nhập') }}
                </x-primary-button>
            </div>

            @if (Route::has('register'))
                <div class="text-center pt-4 border-t border-[color:var(--line-soft)]">
                    <p class="text-sm text-[color:var(--text-muted)]">
                        {{ __('Chưa có tài khoản?') }}
                        <a href="{{ route('register') }}" class="text-[color:var(--brand)] underline underline-offset-2 hover:no-underline font-medium focus:outline-none">
                            {{ __('Đăng ký ngay') }}
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </form>
</x-guest-layout>

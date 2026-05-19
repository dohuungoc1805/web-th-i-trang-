<x-guest-layout>
    <div class="mb-6">
        <h1 class="shop-heading text-3xl font-semibold text-[color:var(--brand)]">Đăng ký tài khoản</h1>
        <p class="mt-2 text-sm text-[color:var(--text-muted)]">Lưu địa chỉ, theo dõi đơn hàng và quản lý yêu thích.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Họ tên')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mật khẩu')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Xác nhận mật khẩu')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                @if (Route::has('password.request'))
                    <a class="text-sm text-[color:var(--brand)] underline underline-offset-2 hover:no-underline focus:outline-none" href="{{ route('password.request') }}">
                        {{ __('Quên mật khẩu?') }}
                    </a>
                @endif

                <x-primary-button>
                    {{ __('Đăng ký') }}
                </x-primary-button>
            </div>

            <div class="text-center pt-4 border-t border-[color:var(--line-soft)]">
                <p class="text-sm text-[color:var(--text-muted)]">
                    {{ __('Đã có tài khoản?') }}
                    <a href="{{ route('login') }}" class="text-[color:var(--brand)] underline underline-offset-2 hover:no-underline font-medium focus:outline-none">
                        {{ __('Đăng nhập ngay') }}
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>

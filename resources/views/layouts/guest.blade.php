<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-[color:var(--bg-soft)] px-4 py-8 sm:px-8 sm:py-12">
            <div class="mx-auto grid w-full max-w-[1100px] overflow-hidden rounded-[var(--radius-ui)] border border-[color:var(--line-soft)] bg-[color:var(--surface)] shadow-[var(--shadow-card)] lg:grid-cols-[1.1fr_1fr]">
                <aside class="hidden flex-col justify-between border-r border-[color:var(--line-soft)] bg-gradient-to-br from-[#1a1a2e] to-[#16213e] p-10 text-white lg:flex">
                    <div>
                        <a href="{{ route('home') }}" class="shop-heading text-3xl font-bold text-white">{{ config('app.name') }}</a>
                        <p class="mt-6 max-w-sm text-sm leading-relaxed text-white/80">
                            Đăng nhập để quản lý đơn hàng, danh sách yêu thích và thông tin cá nhân.
                        </p>
                        <div class="mt-10 space-y-3 text-sm text-[color:var(--gold)]">
                            <p>• Thanh toán an toàn, địa chỉ đã lưu</p>
                            <p>• Theo dõi đơn hàng mọi lúc</p>
                            <p>• Ưu đãi dành riêng cho thành viên</p>
                        </div>
                    </div>
                </aside>

                <main class="p-6 sm:p-10">
                    <div class="mb-8">
                        <a href="{{ route('home') }}" class="shop-heading text-2xl font-bold text-[color:var(--primary)]">{{ config('app.name') }}</a>
                    </div>

                    <div class="mx-auto w-full max-w-md">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>

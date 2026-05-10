<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-[color:var(--bg-soft)] px-4 py-8 sm:px-8 sm:py-12">
            <div class="mx-auto grid w-full max-w-[1100px] overflow-hidden border border-[color:var(--line-soft)] bg-[color:var(--surface)] lg:grid-cols-[1.1fr_1fr]">
                <aside class="hidden border-r border-[color:var(--line-soft)] bg-[#e9e3d6] p-10 lg:block">
                    <a href="{{ route('home') }}" class="shop-heading text-3xl font-semibold text-[color:var(--brand)]">Fashion Mall</a>
                    <p class="mt-6 max-w-sm text-sm leading-7 text-[color:var(--text-muted)]">
                        Welcome back to a calmer shopping experience. Sign in to manage orders, wishlist and personal details.
                    </p>
                    <div class="mt-10 space-y-4 text-sm text-[color:var(--brand)]">
                        <p>• Refined account dashboard</p>
                        <p>• Secure checkout and saved addresses</p>
                        <p>• Personal order tracking</p>
                    </div>
                </aside>

                <main class="p-6 sm:p-10">
                    <div class="mb-8">
                        <a href="{{ route('home') }}" class="shop-heading text-2xl font-semibold text-[color:var(--brand)]">Fashion Mall</a>
                    </div>

                    <div class="mx-auto w-full max-w-md">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>

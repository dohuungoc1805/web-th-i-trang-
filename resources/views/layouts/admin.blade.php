<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 antialiased text-slate-900">
    <div class="flex min-h-screen">
        <aside class="flex w-60 flex-col border-r border-slate-800/80 bg-slate-950 text-slate-200">
            <div class="border-b border-slate-800 px-4 py-5">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-tight text-white">
                    <span class="text-orange-400">Fashion</span> Admin
                </a>
                <p class="mt-1 text-xs text-slate-500">Store management</p>
            </div>
            <nav class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4">
                <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <span class="text-base leading-none">📊</span> Dashboard
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    <span class="text-base leading-none">📁</span> Categories
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    <span class="text-base leading-none">🏷️</span> Products
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.index') || request()->routeIs('admin.orders.show') || request()->routeIs('admin.orders.update') || request()->routeIs('admin.orders.bulk')">
                    <span class="text-base leading-none">📦</span> Orders
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    <span class="text-base leading-none">👤</span> Users
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.coupons.index')" :active="request()->routeIs('admin.coupons.*')">
                    <span class="text-base leading-none">🎟️</span> Coupons
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.banners.index')" :active="request()->routeIs('admin.banners.*')">
                    <span class="text-base leading-none">🖼️</span> Banners
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.reviews-moderation.index')" :active="request()->routeIs('admin.reviews-moderation.*')">
                    <span class="text-base leading-none">⭐</span> Reviews
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.orders.export')" :active="request()->routeIs('admin.orders.export')">
                    <span class="text-base leading-none">⬇️</span> Export CSV
                </x-admin.nav-link>
            </nav>
            <div class="border-t border-slate-800 p-4">
                <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                    ← Back to storefront
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-10 flex items-center justify-end border-b border-slate-200 bg-white/95 px-6 py-4 backdrop-blur supports-[backdrop-filter]:bg-white/80">
                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->email }}</span>
                    <form method="post" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 font-medium text-white hover:bg-slate-800">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if(session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-stone-900 antialiased">
    @include('partials.shop-header')
    <main class="mx-auto max-w-[1200px] px-4 py-10 sm:px-8 lg:px-10 lg:py-12">
        @if(session('status'))
            <div class="mb-4 border border-stone-300 bg-[#f5f2ea] px-4 py-3 text-sm text-stone-700">{{ session('status') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 border border-red-200 bg-red-50/90 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 border border-red-200 bg-red-50/90 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    @include('partials.shop-footer')
    @include('partials.chat-widget')
</body>
</html>

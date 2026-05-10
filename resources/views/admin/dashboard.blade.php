@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto max-w-6xl space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Overview, revenue and inventory alerts.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Revenue (7 days)</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($revenue7, 0, ',', '.') }} <span class="text-base font-normal text-slate-500">₫</span></p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Revenue (30 days)</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($revenue30, 0, ',', '.') }} <span class="text-base font-normal text-slate-500">₫</span></p>
            </div>
            <div class="rounded-2xl border border-orange-100 bg-gradient-to-br from-orange-50 to-white p-5 shadow-sm ring-1 ring-orange-100 sm:col-span-2 lg:col-span-1">
                <p class="text-xs font-medium uppercase tracking-wide text-orange-800/80">Registered users</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">{{ $userCount }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-sm font-semibold text-slate-800">Orders by status</h2>
                <ul class="space-y-2 text-sm">
                    @foreach($ordersByStatus as $s => $c)
                        <li class="flex justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span class="text-slate-600">{{ ucfirst($s) }}</span>
                            <span class="font-semibold text-slate-900">{{ $c }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-sm font-semibold text-slate-800">Low stock (≤{{ config('shop.low_stock_threshold') }})</h2>
                <ul class="max-h-48 space-y-2 overflow-y-auto text-sm">
                    @forelse($lowStock as $v)
                        <li class="rounded-lg border border-amber-100 bg-amber-50 px-3 py-2 text-amber-950">
                            {{ $v->product->name }} — {{ $v->size }}/{{ $v->color }}: <strong>{{ $v->stock }}</strong>
                        </li>
                    @empty
                        <li class="text-slate-500">All variants above threshold.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-semibold text-slate-800">Top products (quantity sold)</h2>
            <ol class="list-inside list-decimal space-y-2 text-sm text-slate-700">
                @foreach($topProducts as $r)
                    <li><span class="font-medium text-slate-900">{{ $r->name }}</span> — {{ $r->sold }} sold</li>
                @endforeach
            </ol>
        </div>
    </div>
@endsection

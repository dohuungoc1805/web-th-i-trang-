@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
    <div class="admin-shell space-y-8">
        <div class="admin-page-head">
            <div>
                <h1 class="admin-page-title">Tổng quan</h1>
                <p class="admin-page-lead">Doanh thu, đơn hàng theo trạng thái và cảnh báo tồn kho.</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="admin-card border-orange-100/80 bg-gradient-to-br from-white to-orange-50/40">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Doanh thu 7 ngày</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($revenue7, 0, ',', '.') }} <span class="text-base font-normal text-slate-500">₫</span></p>
            </div>
            <div class="admin-card">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Doanh thu 30 ngày</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($revenue30, 0, ',', '.') }} <span class="text-base font-normal text-slate-500">₫</span></p>
            </div>
            <div class="admin-card border-orange-200/60 bg-gradient-to-br from-orange-50 to-white sm:col-span-2 lg:col-span-1">
                <p class="text-xs font-semibold uppercase tracking-wide text-orange-800/90">Người dùng đã đăng ký</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">{{ $userCount }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="admin-card">
                <h2 class="mb-4 text-sm font-bold text-slate-800">Đơn theo trạng thái</h2>
                <ul class="space-y-2 text-sm">
                    @foreach($ordersByStatus as $s => $c)
                        <li class="flex justify-between rounded-xl bg-slate-50 px-4 py-2.5">
                            <span class="text-slate-600">{{ \App\Enums\OrderStatus::tryFrom($s)?->label() ?? $s }}</span>
                            <span class="font-semibold text-slate-900">{{ $c }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="admin-card">
                <h2 class="mb-4 text-sm font-bold text-slate-800">Tồn kho thấp (≤ {{ config('shop.low_stock_threshold') }})</h2>
                <ul class="max-h-52 space-y-2 overflow-y-auto text-sm">
                    @forelse($lowStock as $v)
                        <li class="rounded-xl border border-amber-100 bg-amber-50 px-3 py-2 text-amber-950">
                            {{ $v->product->name }} — {{ $v->size }}/{{ $v->color }}: <strong>{{ $v->stock }}</strong>
                        </li>
                    @empty
                        <li class="text-slate-500">Mọi biến thể đều trên ngưỡng.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="admin-card">
            <h2 class="mb-4 text-sm font-bold text-slate-800">Sản phẩm bán chạy (theo số lượng)</h2>
            <ol class="list-inside list-decimal space-y-2 text-sm text-slate-700">
                @foreach($topProducts as $r)
                    <li><span class="font-medium text-slate-900">{{ $r->name }}</span> — {{ $r->sold }} đã bán</li>
                @endforeach
            </ol>
        </div>
    </div>
@endsection

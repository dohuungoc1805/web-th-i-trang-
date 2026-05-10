@extends('layouts.shop')

@section('title', 'My orders')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">My orders</h1>
            <p class="mt-1 text-sm text-stone-500">Track purchases and delivery status.</p>
        </div>

        <div class="space-y-3">
            @forelse($orders as $o)
                <a href="{{ route('orders.show', $o) }}" class="flex flex-col gap-2 rounded-xl border border-stone-200 bg-white p-4 shadow-sm transition hover:border-orange-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="font-semibold text-stone-900">{{ $o->order_number }}</span>
                        <p class="mt-1 text-sm text-stone-500">{{ $o->created_at?->format('M j, Y · H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        <span class="inline-flex rounded-full bg-stone-100 px-2.5 py-0.5 font-medium capitalize text-stone-700">{{ $o->status }}</span>
                        <span class="font-semibold text-orange-600">{{ number_format((float) $o->total, 0, ',', '.') }} ₫</span>
                    </div>
                </a>
            @empty
                <div class="rounded-xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-500">
                    No orders yet. <a href="{{ route('products.index') }}" class="font-medium text-orange-600 hover:underline">Start shopping</a>
                </div>
            @endforelse
        </div>

        @if($orders->hasPages())
            <div class="pt-2">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection

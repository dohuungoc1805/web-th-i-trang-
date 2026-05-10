@extends('layouts.shop')

@section('title', $order->order_number)

@section('content')
    <a href="{{ route('orders.index') }}" class="text-sm text-stone-600 hover:underline">&larr; Orders</a>
    <h1 class="text-2xl font-semibold mt-2">{{ $order->order_number }}</h1>
    <p class="text-stone-600">Status: <strong>{{ ucfirst($order->status) }}</strong>
        @if($order->tracking_number) — tracking: {{ $order->tracking_number }}@endif
    </p>
    <div class="mt-4 border rounded p-4 bg-white text-sm space-y-1">
        <p>{{ $order->recipient_name }} — {{ $order->phone }}</p>
        <p>{{ $order->line1 }}@if($order->line2), {{ $order->line2 }}@endif</p>
        <p>{{ $order->city }} {{ $order->postal_code }} {{ $order->country }}</p>
    </div>
    <h2 class="font-medium mt-6">Items</h2>
    <ul class="divide-y border rounded bg-white">
        @foreach($order->items as $i)
            <li class="p-3 flex justify-between text-sm">
                <span>{{ $i->name }} @if($i->size) ({{ $i->size }} / {{ $i->color }}) @endif × {{ $i->quantity }}</span>
                <span>{{ number_format((float)$i->line_total,0,',','.') }}</span>
            </li>
        @endforeach
    </ul>
    <p class="text-right mt-2 font-medium">Total: {{ number_format((float)$order->total,0,',','.') }} VND (COD)</p>
    @if($order->status==='pending' || $order->status==='processing')
    <form method="post" action="{{ route('orders.cancel', $order) }}">@csrf
        <button class="text-red-600 text-sm mt-4 hover:underline" type="submit" onclick="return confirm('Cancel this order?')">Cancel order</button>
    </form>
    @endif
@endsection

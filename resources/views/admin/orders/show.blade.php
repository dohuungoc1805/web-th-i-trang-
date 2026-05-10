@extends('layouts.admin')
@section('title', $order->order_number)
@section('content')
    <a href="{{ route('admin.orders.index') }}" class="text-sm underline">&larr; Orders</a>
    <h1 class="text-2xl font-semibold mt-1">{{ $order->order_number }}</h1>
    <p class="text-sm">User: {{ $order->user?->email }} — {{ $order->created_at }}</p>
    <form method="post" action="{{ route('admin.orders.update', $order) }}" class="mt-4 max-w-lg space-y-2 text-sm">@csrf @method('PATCH')
        <div>
            <label>Status</label>
            <select name="status" class="w-full border rounded">@foreach(\App\Enums\OrderStatus::cases() as $s)<option value="{{ $s->value }}" @selected($order->status===$s->value)>{{ $s->label() }}</option>@endforeach</select>
        </div>
        <div><label>Tracking</label><input name="tracking_number" class="w-full border rounded" value="{{ old('tracking_number', $order->tracking_number) }}"/></div>
        <div><label>Internal note</label><textarea name="admin_note" class="w-full border rounded" rows="2">{{ old('admin_note', $order->admin_note) }}</textarea></div>
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Save</button>
    </form>
    <h2 class="font-medium mt-6">Items</h2>
    <ul class="text-sm border rounded bg-white divide-y">@foreach($order->items as $i)<li class="p-2 flex justify-between"><span>{{ $i->name }} × {{ $i->quantity }}</span><span>{{ $i->line_total }}</span></li>@endforeach</ul>
    <p class="text-right font-medium mt-2">Total: {{ $order->total }} ({{ $order->payment_method }})</p>
@endsection

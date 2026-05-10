@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
    <h1 class="text-2xl font-semibold mb-4">Orders</h1>
    <form method="get" class="flex flex-wrap gap-2 text-sm mb-3">
        <input name="q" class="border rounded px-2" value="{{ request('q') }}" placeholder="Order # or email" />
        <select name="status" class="border rounded">
            <option value="">All status</option>
            @foreach(\App\Enums\OrderStatus::cases() as $s)<option value="{{ $s->value }}" @selected(request('status')===$s->value)>{{ $s->label() }}</option>@endforeach
        </select>
        <button class="bg-slate-200 rounded px-2" type="submit">Filter</button>
    </form>
    <form method="post" action="{{ route('admin.orders.bulk') }}" class="text-sm space-y-2">@csrf
        <div class="flex items-center gap-2">
            <select name="status" class="border rounded" required>
                @foreach(\App\Enums\OrderStatus::cases() as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach
            </select>
            <button class="bg-slate-200 rounded px-2" type="submit">Apply to selected</button>
        </div>
        <table class="w-full bg-white rounded border text-sm">
            <thead><tr class="border-b text-left"><th class="p-2 w-6"></th><th>Order</th><th>User</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
            @foreach($orders as $o)
                <tr class="border-b">
                    <td class="p-2"><input type="checkbox" name="order_ids[]" value="{{ $o->id }}" /></td>
                    <td class="p-2">{{ $o->order_number }}</td>
                    <td>{{ $o->user?->email }}</td>
                    <td>{{ $o->status }}</td>
                    <td>{{ number_format((float)$o->total,0,',','.') }}</td>
                    <td class="p-2"><a class="underline" href="{{ route('admin.orders.show', $o) }}">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </form>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection

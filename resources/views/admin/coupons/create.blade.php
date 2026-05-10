@extends('layouts.admin')
@section('title', 'New coupon')
@section('content')
    <h1 class="text-xl font-semibold mb-3">New coupon</h1>
    <form method="post" action="{{ route('admin.coupons.store') }}" class="max-w-md space-y-2 text-sm">@csrf
        <input class="w-full border rounded" name="code" required placeholder="CODE" value="{{ old('code') }}" />
        <select name="type" class="w-full border rounded" required>
            <option value="percent">Percent</option>
            <option value="fixed">Fixed amount</option>
        </select>
        <input class="w-full border rounded" name="value" type="number" step="0.01" required value="{{ old('value') }}" />
        <input class="w-full border rounded" name="min_order_amount" type="number" step="0.01" value="{{ old('min_order_amount',0) }}" />
        <input class="w-full border rounded" name="max_uses" type="number" placeholder="Max uses" value="{{ old('max_uses') }}" />
        <input class="w-full border rounded" name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" />
        <input class="w-full border rounded" name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" />
        <label class="flex gap-2 items-center"><input type="checkbox" name="is_active" value="1" checked /> Active</label>
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Save</button>
    </form>
@endsection

@extends('layouts.admin')
@section('title', 'Edit coupon')
@section('content')
    <h1 class="text-xl font-semibold mb-3">Edit {{ $coupon->code }}</h1>
    <form method="post" action="{{ route('admin.coupons.update', $coupon) }}" class="max-w-md space-y-2 text-sm">@csrf @method('PUT')
        <input class="w-full border rounded" name="code" value="{{ old('code', $coupon->code) }}" required />
        <select name="type" class="w-full border rounded">@foreach(\App\Enums\CouponType::cases() as $t)<option value="{{ $t->value }}" @selected($coupon->type===$t->value)>{{ $t->value }}</option>@endforeach</select>
        <input class="w-full border rounded" name="value" type="number" step="0.01" value="{{ old('value', $coupon->value) }}" required />
        <input class="w-full border rounded" name="min_order_amount" type="number" step="0.01" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" />
        <input class="w-full border rounded" name="used_count" type="number" value="{{ old('used_count', $coupon->used_count) }}" />
        <input class="w-full border rounded" name="max_uses" type="number" value="{{ old('max_uses', $coupon->max_uses) }}" />
        <input class="w-full border rounded" name="starts_at" type="datetime-local" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}" />
        <input class="w-full border rounded" name="ends_at" type="datetime-local" value="{{ old('ends_at', $coupon->ends_at?->format('Y-m-d\TH:i')) }}" />
        <label class="flex gap-2 items-center"><input type="checkbox" name="is_active" value="1" @checked($coupon->is_active) /> Active</label>
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Update</button>
    </form>
@endsection

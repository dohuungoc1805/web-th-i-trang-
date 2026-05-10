@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Checkout (COD)</h1>
    <form method="post" action="{{ route('checkout.store') }}" class="grid md:grid-cols-2 gap-8">@csrf
        <div class="space-y-3">
            <h2 class="font-medium">Shipping</h2>
            @if($addresses->isNotEmpty())
            <div>
                <label class="text-sm">Use saved address</label>
                <select name="address_id" class="w-full border rounded mt-1">
                    <option value="">— New address below —</option>
                    @foreach($addresses as $a)
                        <option value="{{ $a->id }}" @selected($a->is_default)>
                            {{ $a->full_name }} — {{ $a->line1 }}, {{ $a->city }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <p class="text-sm text-stone-500">Or enter a new address (leave "saved" empty):</p>
            <input name="recipient_name" class="w-full border rounded" placeholder="Full name" value="{{ old('recipient_name', auth()->user()->name) }}" />
            <input name="phone" class="w-full border rounded" placeholder="Phone" value="{{ old('phone', auth()->user()->phone) }}" />
            <input name="line1" class="w-full border rounded" placeholder="Address line" value="{{ old('line1') }}" />
            <input name="line2" class="w-full border rounded" placeholder="Line 2" value="{{ old('line2') }}" />
            <div class="grid grid-cols-2 gap-2">
                <input name="city" class="w-full border rounded" placeholder="City" value="{{ old('city') }}" />
                <input name="state" class="w-full border rounded" placeholder="State" value="{{ old('state') }}" />
            </div>
            <div class="grid grid-cols-2 gap-2">
                <input name="postal_code" class="w-full border rounded" placeholder="Postal" value="{{ old('postal_code') }}" />
                <input name="country" class="w-full border rounded" placeholder="Country" value="{{ old('country', 'VN') }}" />
            </div>
            <textarea name="customer_note" class="w-full border rounded p-2" rows="2" placeholder="Note for delivery">{{ old('customer_note') }}</textarea>
        </div>
        <div>
            <h2 class="font-medium mb-2">Summary</h2>
            <div class="border rounded p-4 bg-white text-sm space-y-1">
                <p>Subtotal: {{ number_format($totals['subtotal'], 0, ',', '.') }}</p>
                <p>Discount: -{{ number_format($totals['discount'], 0, ',', '.') }}</p>
                <p>Shipping: {{ number_format($totals['shipping'], 0, ',', '.') }}</p>
                <p class="pt-2 font-semibold">Total: {{ number_format($totals['total'], 0, ',', '.') }} VND</p>
                <p class="text-xs text-stone-500 mt-2">Payment: cash on delivery.</p>
            </div>
            <button class="mt-4 w-full rounded bg-stone-900 text-white py-2" type="submit">Place order</button>
        </div>
    </form>
@endsection

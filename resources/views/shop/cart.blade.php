@extends('layouts.shop')

@section('title', 'Cart')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Cart</h1>
    @if($cart->items->isEmpty())
        <p class="text-stone-600">Your cart is empty. <a href="{{ route('products.index') }}" class="underline">Continue shopping</a></p>
    @else
        <div class="space-y-4">
            @foreach($cart->items as $line)
                @php $v = $line->variant; $p = $v?->product; $unit = $v ? (float)$v->unitPriceCents() : 0; @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 border rounded-lg p-3 bg-white">
                    <div>
                        <p class="font-medium">{{ $p?->name }} — {{ $v?->size }} / {{ $v?->color }}</p>
                        <p class="text-sm text-stone-600">{{ number_format($unit, 0, ',', '.') }} VND × {{ $line->quantity }}</p>
                    </div>
                    <form method="post" action="{{ route('cart.update', $line) }}">@csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $line->quantity }}" min="0" class="w-16 border rounded" />
                        <button class="text-sm underline ml-2" type="submit">Update</button>
                    </form>
                </div>
            @endforeach
        </div>
        <form method="post" action="{{ route('cart.coupon') }}" class="mt-6 flex gap-2">@csrf
            <input name="code" class="border rounded px-2 py-1 text-sm" placeholder="Coupon" value="{{ $cart->applied_coupon_code }}" />
            <button type="submit" class="bg-stone-200 rounded px-3 text-sm">Apply</button>
        </form>
        @if($cart->applied_coupon_code)
        <form method="post" action="{{ route('cart.coupon.remove') }}">@csrf @method('DELETE')<button class="text-sm text-red-600" type="submit">Remove coupon</button></form>
        @endif
        <div class="mt-6 text-right space-y-1 text-sm max-w-sm ml-auto">
            <p>Subtotal: <strong>{{ number_format($totals['subtotal'], 0, ',', '.') }}</strong></p>
            <p>Discount: <strong>-{{ number_format($totals['discount'], 0, ',', '.') }}</strong></p>
            <p>Shipping: <strong>{{ number_format($totals['shipping'], 0, ',', '.') }}</strong></p>
            <p class="text-lg">Total: <strong>{{ number_format($totals['total'], 0, ',', '.') }} VND</strong></p>
        </div>
        <div class="mt-6 flex justify-end">
            @auth
                <a href="{{ route('checkout.create') }}" class="inline-block rounded bg-stone-900 text-white px-4 py-2">Checkout</a>
            @else
                <a href="{{ route('login') }}" class="inline-block rounded bg-stone-900 text-white px-4 py-2">Login to checkout</a>
            @endauth
        </div>
    @endif
@endsection

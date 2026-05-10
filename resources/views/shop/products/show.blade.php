@extends('layouts.shop')

@section('title', $product->name)

@section('content')
    @php
        $img = $product->mainImageUrl();
    @endphp
    <div class="grid md:grid-cols-2 gap-8">
        <div>
            <img src="{{ $img }}" alt="" class="w-full rounded-xl border object-cover max-h-[520px]" />
            @if($product->images->count())
                <div class="flex gap-2 mt-2">
                    @foreach($product->images as $pi)
                        <img src="{{ $pi->publicUrl() }}" class="h-16 w-16 object-cover rounded" alt="" />
                    @endforeach
                </div>
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
            <p class="text-stone-600 text-sm mt-1">{{ $product->category?->name }}</p>
            <p class="text-lg font-medium mt-4">{{ number_format((float)$product->price, 0, ',', '.') }} VND
                @if($product->compare_price)
                    <span class="text-stone-400 line-through text-sm ml-2">{{ number_format((float)$product->compare_price, 0, ',', '.') }}</span>
                @endif
            </p>
            <div class="prose prose-sm max-w-none mt-4 text-stone-700">{!! nl2br(e($product->description)) !!}</div>

            <form class="mt-6 space-y-3" method="post" action="{{ route('cart.add') }}">@csrf
                <div>
                    <label class="text-sm font-medium">Size / Color / Stock</label>
                    <select name="product_variant_id" class="mt-1 w-full rounded border-stone-300" required>
                        @foreach($product->variants as $v)
                            <option value="{{ $v->id }}">{{ $v->size }} — {{ $v->color }} ({{ $v->stock }} left)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm">Qty</label>
                    <input type="number" name="quantity" value="1" min="1" class="mt-1 w-24 rounded border-stone-300" />
                </div>
                <div class="flex flex-wrap gap-2">
                    <button class="rounded bg-stone-900 text-white px-4 py-2 text-sm" type="submit">Add to cart</button>
                </div>
            </form>
            @auth
            <form method="post" action="{{ route('wishlist.toggle', $product) }}" class="mt-2">@csrf
                <button type="submit" class="rounded border border-stone-300 px-4 py-2 text-sm">Add to wishlist</button>
            </form>
            @endauth

            @auth
            <form method="post" action="{{ route('reviews.store', $product) }}" class="mt-10 space-y-2 border-t pt-6">
                @csrf
                <h3 class="font-medium">Write a review</h3>
                <p class="text-xs text-stone-500">For completed orders containing this product. Enter the numeric order id from <a href="{{ route('orders.index') }}" class="underline">My orders</a> (order must be completed).</p>
                <input name="order_id" class="w-full border rounded px-2 py-1" placeholder="Order id" value="{{ old('order_id') }}" required />
                <div class="flex items-center gap-2">
                    <span class="text-sm">Rating</span>
                    <select name="rating" class="border rounded" required>
                        @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}</option>@endfor
                    </select>
                </div>
                <textarea name="comment" class="w-full border rounded p-2 text-sm" rows="3" placeholder="Comment (optional)">{{ old('comment') }}</textarea>
                <button class="rounded bg-stone-800 text-white text-sm px-3 py-1" type="submit">Submit review</button>
            </form>
            @endauth

            <div class="mt-10">
                <h3 class="font-medium mb-2">Reviews ({{ $reviews->count() }})</h3>
                <div class="space-y-3">
                    @forelse($reviews as $r)
                        <div class="border rounded-lg p-3 text-sm">
                            <div class="flex justify-between">
                                <span class="font-medium">{{ $r->user->name }}</span>
                                <span>{{ $r->rating }}/5</span>
                            </div>
                            <p class="text-stone-600 mt-1">{{ $r->comment }}</p>
                        </div>
                    @empty
                        <p class="text-stone-500 text-sm">No public reviews yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

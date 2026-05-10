@extends('layouts.shop')

@section('title', 'Wishlist')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Wishlist</h1>
            <p class="mt-1 text-sm text-stone-500">Saved items — prices update when you open the product.</p>
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @forelse($items as $w)
                @php $p = $w->product; @endphp
                <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm transition hover:border-orange-200 hover:shadow-md">
                    <a href="{{ route('products.show', $p->slug) }}" class="block aspect-[4/5] overflow-hidden bg-stone-100">
                        <img src="{{ $p->mainImageUrl() }}" alt="" class="h-full w-full object-cover transition hover:scale-[1.02]" loading="lazy" />
                    </a>
                    <div class="flex flex-col gap-2 p-3">
                        <a href="{{ route('products.show', $p->slug) }}" class="line-clamp-2 text-sm font-medium text-stone-900 hover:text-orange-600">{{ $p->name }}</a>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-orange-600">{{ number_format((float) $p->price, 0, ',', '.') }} ₫</span>
                            <form method="post" action="{{ route('wishlist.toggle', $p) }}">@csrf
                                <button class="text-xs font-medium text-red-600 hover:underline" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-stone-300 bg-stone-50/80 py-12 text-center text-stone-500">
                    Your wishlist is empty. <a href="{{ route('products.index') }}" class="font-medium text-orange-600 hover:underline">Browse products</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@props(['product'])
<a href="{{ route('products.show', $product->slug) }}" {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden border border-[color:var(--line-soft)] bg-[color:var(--surface)] transition duration-300 hover:bg-[#f8f5ed]']) }}>
    <div class="relative aspect-[4/5] overflow-hidden bg-stone-100">
        <img src="{{ $product->mainImageUrl() }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" loading="lazy" />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/12 via-transparent to-transparent opacity-0 transition group-hover:opacity-100"></div>
        @if($product->discountPercent())
            <span class="absolute left-2 top-2 border border-[color:var(--line-soft)] bg-[#efe9dd] px-2 py-0.5 text-[11px] font-semibold text-[color:var(--brand)]">-{{ $product->discountPercent() }}%</span>
        @elseif($product->is_featured)
            <span class="absolute left-2 top-2 border border-[color:var(--line-soft)] bg-[#efe9dd] px-2 py-0.5 text-[11px] font-semibold text-[color:var(--brand)]">Hot</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-3.5">
        <p class="text-sm font-medium text-stone-900 line-clamp-2 min-h-[2.5rem]">{{ $product->name }}</p>
        @if($product->category)
            <p class="mt-1 text-xs font-medium uppercase tracking-wide text-stone-500 line-clamp-1">{{ $product->category->name }}</p>
        @endif
        <div class="mt-auto flex flex-wrap items-baseline gap-1.5 pt-2">
            <span class="text-base font-bold text-[color:var(--brand)]">{{ number_format((float) $product->price, 0, ',', '.') }} ₫</span>
            @if($product->compare_price && (float) $product->compare_price > (float) $product->price)
                <span class="text-xs text-stone-400 line-through">{{ number_format((float) $product->compare_price, 0, ',', '.') }} ₫</span>
            @endif
        </div>
        @if($product->review_count > 0)
            <p class="mt-1 text-xs text-stone-500">★ {{ number_format((float) $product->average_rating, 1) }} ({{ $product->review_count }})</p>
        @endif
    </div>
</a>

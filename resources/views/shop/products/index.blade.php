@extends('layouts.shop')

@section('title', 'Shop — '.config('app.name'))

@section('content')
    <div class="mb-6">
        <span class="soft-chip mb-3">Discover Your Style</span>
        <h1 class="shop-heading text-3xl font-bold text-stone-900 sm:text-4xl">Products</h1>
        <p class="mt-2 max-w-2xl text-sm text-[color:var(--text-muted)] sm:text-base">Refined essentials and statement pieces, selected to elevate your daily wardrobe.</p>
    </div>

    <div class="flex flex-col gap-6 md:flex-row md:gap-8">
        <aside class="w-full md:w-64">
            <div class="shop-shell space-y-4 p-4 md:sticky md:top-24">
                <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-stone-500">Filters</h2>
                <form method="get" class="space-y-3 text-sm">
                <input type="hidden" name="q" value="{{ request('q') }}" />
                <label class="block">Category
                    <select name="category" class="field-control" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Min <input name="min" type="number" class="field-control" value="{{ request('min') }}" placeholder="0" /></label>
                <label>Max <input name="max" type="number" class="field-control" value="{{ request('max') }}" placeholder="999000" /></label>
                <label>Sort
                    <select name="sort" class="field-control" onchange="this.form.submit()">
                        <option value="newest" @selected(request('sort')==='newest'||!request('sort'))>Newest</option>
                        <option value="price_asc" @selected(request('sort')==='price_asc')>Price low</option>
                        <option value="price_desc" @selected(request('sort')==='price_desc')>Price high</option>
                        <option value="name" @selected(request('sort')==='name')>Name</option>
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <button class="border border-[color:var(--brand)] bg-[color:var(--brand)] px-3 py-2 text-sm font-semibold text-[color:var(--surface)] transition hover:bg-[color:var(--brand-deep)]" type="submit">Apply</button>
                    <a href="{{ route('products.index') }}" class="border border-[color:var(--line-soft)] px-3 py-2 text-center text-sm font-semibold text-stone-600 transition hover:bg-[#ebe6db]">Reset</a>
                </div>
                </form>
            </div>
        </aside>
        <div class="flex-1">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border border-[color:var(--line-soft)] bg-[color:var(--surface)] px-4 py-2">
                <p class="text-sm text-stone-500">Showing <span class="font-semibold text-stone-800">{{ $products->total() }}</span> products</p>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="text-xs font-semibold text-[color:var(--brand)] hover:underline">Newest first</a>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
                @forelse($products as $p)
                    <x-product-card :product="$p" />
                @empty
                    <p class="col-span-2 rounded-2xl border border-dashed border-stone-300 bg-white/70 p-8 text-center text-stone-500 lg:col-span-3">No products found.</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        </div>
    </div>
@endsection

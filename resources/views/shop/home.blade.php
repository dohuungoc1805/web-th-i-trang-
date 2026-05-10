@extends('layouts.shop')

@section('title', 'Home — '.config('app.name'))

@section('content')
    @php
        $catIcons = [
            'women' => '👗',
            'men' => '👔',
            'kids' => '🧒',
            'shoes-bags' => '👟',
            'beauty' => '✨',
        ];
    @endphp

    {{-- Top promo strip --}}
    <div class="relative left-1/2 right-1/2 -mx-[50vw] mb-10 w-screen max-w-[100vw] border-y border-[color:var(--line-soft)] bg-[#e9e3d6] px-4 py-2.5 text-center text-xs font-medium text-[color:var(--brand)] sm:text-sm">
        <span class="inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
            <span>Thoughtful products for everyday rituals and elevated routines</span>
            <a href="{{ route('products.index') }}" class="underline underline-offset-2 hover:no-underline">Explore collection →</a>
        </span>
    </div>

    {{-- Hero intro --}}
    <section class="mb-12 grid gap-8 border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-7 sm:p-10 lg:grid-cols-2 lg:items-center">
        <div class="space-y-5">
            <span class="soft-chip">New Season Collection</span>
            <h1 class="shop-heading text-4xl font-semibold leading-tight text-stone-900 sm:text-5xl">Objects for body, home and wardrobe—curated with quiet precision.</h1>
            <p class="max-w-xl text-sm text-[color:var(--text-muted)] sm:text-base">A calmer commerce experience with tactile visuals, considered copy and understated interaction that keeps focus on products.</p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('products.index') }}" class="primary-cta">Shop now</a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="secondary-cta">See new arrivals</a>
            </div>
        </div>
        <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
            <div class="border border-[color:var(--line-soft)] bg-[#efe9dd] p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--brand)]">Quiet luxury</p>
                <p class="mt-1 text-sm text-stone-700">Editorial composition with generous breathing room.</p>
            </div>
            <div class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--brand)]">Clear navigation</p>
                <p class="mt-1 text-sm text-stone-700">Minimal menus and focused paths to checkout.</p>
            </div>
            <div class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--brand)]">Refined system</p>
                <p class="mt-1 text-sm text-stone-700">Consistent cards, forms and typography across pages.</p>
            </div>
        </div>
    </section>

    {{-- Hero slider --}}
    @if($banners->isEmpty())
        <div class="relative mb-8 overflow-hidden rounded-2xl border border-stone-200 bg-stone-100 aspect-[21/10] sm:aspect-[3/1] flex items-center justify-center text-stone-500">
            Welcome — add banners in Admin
        </div>
    @else
        @php
            $slidePayload = $banners->map(fn ($b) => [
                'title' => $b->title,
                'link' => $b->link_url ?: '#',
                'img' => $b->imagePublicUrl(),
            ])->values();
        @endphp
        <div class="relative mb-10 overflow-hidden border border-[color:var(--line-soft)] bg-stone-900"
             x-data="{
                slides: {{ \Illuminate\Support\Js::from($slidePayload) }},
                i: 0,
                get n() { return this.slides.length },
                next() { this.i = (this.i + 1) % this.n },
                prev() { this.i = (this.i - 1 + this.n) % this.n },
                go(to) { this.i = to },
                timer: null,
                start() {
                    if (this.timer) clearInterval(this.timer);
                    if (this.n > 1) this.timer = setInterval(() => this.next(), 5200);
                }
             }"
             x-init="start()"
             @mouseenter="clearInterval(timer)"
             @mouseleave="start()"
        >
            <div class="relative aspect-[21/11] sm:aspect-[3/1]">
                <a :href="slides[i].link" class="absolute inset-0 block">
                    <img :src="slides[i].img" :alt="slides[i].title" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-transparent sm:from-black/40"></div>
                    <p class="absolute bottom-4 left-4 right-4 text-lg font-semibold text-white drop-shadow-md sm:text-2xl" x-text="slides[i].title"></p>
                </a>
            </div>
            @if($banners->count() > 1)
                <button type="button" @click="prev()" class="absolute left-2 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/90 p-2 text-stone-800 shadow hover:bg-white" aria-label="Previous slide">‹</button>
                <button type="button" @click="next()" class="absolute right-2 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/90 p-2 text-stone-800 shadow hover:bg-white" aria-label="Next slide">›</button>
                <div class="absolute bottom-3 left-0 right-0 z-10 flex justify-center gap-1.5">
                    @foreach($banners as $idx => $b)
                        <button type="button" @click="go({{ $idx }})" class="h-2 rounded-full transition-all"
                            :class="i === {{ $idx }} ? 'w-6 bg-white' : 'w-2 bg-white/50'"
                            aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- Category shortcut row (marketplace-style) --}}
    <section class="shop-shell mb-10 p-4 sm:p-6">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-stone-500">Categories</h2>
            <a href="{{ route('products.index') }}" class="text-xs font-medium text-orange-600 hover:underline">View all</a>
        </div>
        <div class="-mx-1 flex gap-3 overflow-x-auto pb-1 scrollbar-hide sm:gap-4">
            @foreach($parentCategories as $c)
                @php $icon = $catIcons[$c->slug] ?? '🛍️'; @endphp
                <a href="{{ route('products.index', ['category' => $c->id]) }}" class="flex min-w-[4.5rem] flex-shrink-0 flex-col items-center gap-1.5 p-2 text-center transition hover:bg-[#efe9dd] sm:min-w-[5.5rem]">
                    <span class="flex h-12 w-12 items-center justify-center border border-[color:var(--line-soft)] bg-[#f5f2ea] text-2xl sm:h-14 sm:w-14">{{ $icon }}</span>
                    <span class="max-w-[5.5rem] text-xs font-medium text-stone-800 line-clamp-2">{{ $c->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Flash deals --}}
    @if($flashDeals->isNotEmpty())
        <section class="mb-10 overflow-hidden border border-[color:var(--line-soft)] bg-[color:var(--surface)]">
            <div class="flex items-center justify-between gap-2 border-b border-[color:var(--line-soft)] bg-[#e9e3d6] px-4 py-3 text-[color:var(--brand)]">
                <div class="flex items-center gap-2">
                    <span class="shop-heading text-2xl font-bold tracking-tight">Flash deals</span>
                    <span class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] px-2 py-0.5 text-xs font-medium">Limited time</span>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-semibold underline-offset-2 hover:underline">See all</a>
            </div>
            <div class="grid grid-cols-2 gap-3 p-3 sm:grid-cols-3 md:grid-cols-5 lg:gap-4">
                @foreach($flashDeals as $p)
                    <x-product-card :product="$p" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Featured picks --}}
    <section class="mb-10">
        <div class="mb-4 flex items-end justify-between gap-2 border-b border-stone-200 pb-2">
            <div>
                <h2 class="shop-heading text-3xl font-bold text-stone-900">Featured picks</h2>
                <p class="text-xs text-stone-500">Curated styles for this week</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-medium text-[color:var(--brand)] hover:underline">More</a>
        </div>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-5">
            @foreach($featured as $p)
                <x-product-card :product="$p" />
            @endforeach
        </div>
    </section>

    {{-- Two columns: New vs Top rated --}}
    <div class="mb-10 grid gap-8 lg:grid-cols-2">
        <section>
            <div class="mb-4 flex items-center justify-between border-b border-stone-200 pb-2">
                <h2 class="shop-heading text-3xl font-bold text-stone-900">New arrivals</h2>
                <a href="{{ route('products.index') }}" class="text-xs font-medium text-[color:var(--brand)] hover:underline">View all</a>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($newArrivals->take(6) as $p)
                    <x-product-card :product="$p" />
                @endforeach
            </div>
        </section>
        <section>
            <div class="mb-4 flex items-center justify-between border-b border-stone-200 pb-2">
                <h2 class="shop-heading text-3xl font-bold text-stone-900">Top rated</h2>
                <span class="text-xs text-stone-500">From buyer reviews</span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @forelse($topRated as $p)
                    <x-product-card :product="$p" />
                @empty
                    <p class="col-span-2 text-sm text-stone-500 sm:col-span-3">No ratings yet — be the first to review after purchase.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- More to love --}}
    <section class="mb-6">
        <div class="mb-4 flex items-center justify-between border-b border-stone-200 pb-2">
            <h2 class="shop-heading text-3xl font-bold text-stone-900">More to love</h2>
            <p class="text-xs text-stone-500">Based on what shoppers browse</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4">
            @foreach($moreToLove as $p)
                <x-product-card :product="$p" />
            @endforeach
        </div>
    </section>

    {{-- Trust and benefits --}}
    <section class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <article class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
            <p class="text-sm font-semibold text-stone-900">Fast nationwide shipping</p>
            <p class="mt-1 text-xs text-[color:var(--text-muted)]">Reliable delivery timelines and live updates.</p>
        </article>
        <article class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
            <p class="text-sm font-semibold text-stone-900">Easy 7-day returns</p>
            <p class="mt-1 text-xs text-[color:var(--text-muted)]">Simple process with customer-first support.</p>
        </article>
        <article class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
            <p class="text-sm font-semibold text-stone-900">Secure checkout</p>
            <p class="mt-1 text-xs text-[color:var(--text-muted)]">Protected payment flow and safe transactions.</p>
        </article>
        <article class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4">
            <p class="text-sm font-semibold text-stone-900">Human support team</p>
            <p class="mt-1 text-xs text-[color:var(--text-muted)]">Friendly assistance before and after your order.</p>
        </article>
    </section>
@endsection

<header class="sticky top-0 z-40 border-b border-[color:var(--line-soft)] bg-[#f1ede3]/95 backdrop-blur-md">
    <div class="border-b border-[color:var(--line-soft)] bg-[#e9e3d6]">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between px-4 py-2 text-xs text-[color:var(--text-muted)] sm:px-8 lg:px-10">
            <span class="hidden sm:inline">Complimentary shipping over 299.000 VND and simple returns.</span>
            <div class="flex w-full justify-end gap-4 sm:w-auto">
                <a href="{{ route('products.index') }}" class="aesop-link font-medium">Shop</a>
                <a href="{{ route('cart.index') }}" class="aesop-link font-medium">Cart @if($cartItemCount>0)({{ $cartItemCount }})@endif</a>
            </div>
        </div>
    </div>
    <div class="mx-auto flex max-w-[1200px] flex-wrap items-center gap-3 px-4 py-4 sm:h-20 sm:flex-nowrap sm:px-8 lg:px-10">
        <a href="{{ route('home') }}" class="shrink-0 text-2xl font-bold tracking-tight text-[color:var(--brand)]">
            <span class="shop-heading">Fashion Mall</span>
        </a>
        <form action="{{ route('products.index') }}" method="get" class="order-last flex w-full overflow-hidden border border-[color:var(--line-soft)] bg-[color:var(--surface)] sm:order-none sm:mx-4 sm:flex-1 sm:max-w-2xl">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products, brands, categories..." class="w-full border-0 bg-transparent px-4 py-2.5 text-sm focus:outline-none focus:ring-0" />
            <button type="submit" class="shrink-0 border-l border-[color:var(--line-soft)] px-5 py-2.5 text-sm font-semibold text-[color:var(--brand)] transition hover:bg-[#ebe6db]">Search</button>
        </form>
        <nav class="ml-auto flex flex-wrap items-center justify-end gap-x-3 gap-y-1.5 text-sm">
            <a href="{{ route('products.index') }}" class="aesop-link px-2 py-1 font-medium">Products</a>
            @auth
                <a href="{{ route('wishlist.index') }}" class="aesop-link px-2 py-1 font-medium">Wishlist</a>
                <a href="{{ route('addresses.index') }}" class="aesop-link hidden px-2 py-1 font-medium sm:inline">Addresses</a>
                <a href="{{ route('orders.index') }}" class="aesop-link px-2 py-1 font-medium">Orders</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center border border-[color:var(--line-soft)] bg-[#e9e3d6] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[color:var(--brand)]">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="aesop-link px-2 py-1 font-medium">Account</a>
                <form method="post" action="{{ route('logout') }}" class="inline">@csrf
                    <button type="submit" class="px-2 py-1 text-[color:var(--text-muted)] transition hover:text-[color:var(--brand)]">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="aesop-link px-2 py-1 font-medium">Login</a>
                <a href="{{ route('register') }}" class="border border-[color:var(--brand)] bg-[color:var(--brand)] px-4 py-2 font-semibold text-[color:var(--surface)] transition hover:bg-[color:var(--brand-deep)]">Register</a>
            @endauth
        </nav>
    </div>
</header>

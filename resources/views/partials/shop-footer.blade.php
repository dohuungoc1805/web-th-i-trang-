<footer class="mt-16 border-t border-[color:var(--line-soft)] bg-[#e9e3d6]">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-5 px-4 py-10 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
        <div class="space-y-1">
            <p class="shop-heading text-xl font-bold text-stone-900">{{ config('app.name') }}</p>
            <p class="text-sm text-stone-500">© {{ date('Y') }} {{ config('app.name') }} — curated looks for modern wardrobes.</p>
        </div>
        <form method="post" action="{{ route('newsletter.store') }}" class="flex flex-wrap gap-2 sm:flex-nowrap">
            @csrf
            <input name="email" type="email" required placeholder="Your email for weekly drops" class="w-full border border-[color:var(--line-soft)] bg-[color:var(--surface)] px-3 py-2 text-sm sm:w-64" />
            <button type="submit" class="border border-[color:var(--brand)] bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-[color:var(--surface)] transition hover:bg-[color:var(--brand-deep)]">Join</button>
        </form>
    </div>
</footer>

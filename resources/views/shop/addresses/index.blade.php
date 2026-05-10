@extends('layouts.shop')

@section('title', 'Addresses')

@section('content')
    <div class="mx-auto max-w-2xl space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Saved addresses</h1>
            <p class="mt-1 text-sm text-stone-500">Used at checkout for shipping.</p>
        </div>

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wide text-stone-600">Add new address</h2>
            <form method="post" action="{{ route('addresses.store') }}" class="space-y-3">@csrf
                <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="full_name" required placeholder="Full name" value="{{ old('full_name', auth()->user()->name) }}" />
                <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="phone" required placeholder="Phone" value="{{ old('phone', auth()->user()->phone) }}" />
                <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="line1" required placeholder="Address line 1" value="{{ old('line1') }}" />
                <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="line2" placeholder="Address line 2 (optional)" value="{{ old('line2') }}" />
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="city" required placeholder="City" value="{{ old('city') }}" />
                    <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="state" placeholder="State / Province" value="{{ old('state') }}" />
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="postal_code" required placeholder="Postal code" value="{{ old('postal_code') }}" />
                    <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm uppercase focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400" name="country" value="{{ old('country', 'VN') }}" required maxlength="2" placeholder="Country (ISO)" />
                </div>
                <label class="flex items-center gap-2 text-sm text-stone-700">
                    <input type="checkbox" name="is_default" value="1" class="rounded border-stone-300 text-orange-600 focus:ring-orange-500" />
                    Set as default
                </label>
                <button class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700" type="submit">Save address</button>
            </form>
        </section>

        <ul class="space-y-4">
            @foreach($addresses as $a)
                <li class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    @if($a->is_default)
                        <span class="mb-3 inline-block rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-800">Default</span>
                    @endif
                    <form method="post" action="{{ route('addresses.update', $a) }}" class="space-y-3">@csrf @method('PATCH')
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="full_name" value="{{ $a->full_name }}" required />
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="phone" value="{{ $a->phone }}" required />
                        </div>
                        <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="line1" value="{{ $a->line1 }}" required />
                        <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="line2" value="{{ $a->line2 }}" />
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="city" value="{{ $a->city }}" required />
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="state" value="{{ $a->state }}" />
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm" name="postal_code" value="{{ $a->postal_code }}" required />
                            <input class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm uppercase" name="country" value="{{ $a->country }}" required maxlength="2" />
                        </div>
                        <label class="flex items-center gap-2 text-sm text-stone-700">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-stone-300 text-orange-600 focus:ring-orange-500" @checked($a->is_default) />
                            Default shipping address
                        </label>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <button class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800" type="submit">Update</button>
                        </div>
                    </form>
                    <form method="post" action="{{ route('addresses.destroy', $a) }}" class="mt-3 border-t border-stone-100 pt-3" onsubmit="return confirm('Delete this address?')">@csrf @method('DELETE')
                        <button class="text-sm font-medium text-red-600 hover:underline" type="submit">Delete address</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
@endsection

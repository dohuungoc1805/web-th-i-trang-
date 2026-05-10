<x-app-layout>
    <x-slot name="header">
        <h2 class="shop-heading text-3xl font-semibold leading-tight text-[color:var(--brand)]">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="space-y-6">
            <div class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="border border-[color:var(--line-soft)] bg-[color:var(--surface)] p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

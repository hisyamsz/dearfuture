@extends('layouts.public')

@section('title', 'Confirm your new email address | DearFuture')

@section('content')
<div class="max-w-2xl mx-auto">
    @if ($state === 'confirmed')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <h1 class="font-serif text-3xl text-[#0B192F]">Your email address has been updated.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Your new email address is now active for this sealed letter.
                @if ($alsoUpdatesRecipient)
                    Because this letter is addressed to yourself, it will also arrive at your new email address.
                @endif
            </p>
            <div class="pt-2">
                <x-ui.button :href="route('home')" variant="secondary" size="md">Return home</x-ui.button>
            </div>
        </section>
    @elseif ($state === 'expired')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">Confirmation link expired</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                This email change link is no longer active. You can request a fresh confirmation link from your private manage page.
            </p>
            <div class="pt-2">
                <x-ui.button :href="route('home')" variant="secondary" size="md">Return home</x-ui.button>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <h1 class="font-serif text-3xl text-[#0B192F]">Confirm your new email address</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Click the button below to confirm your new email address for this sealed letter.
                @if ($alsoUpdatesRecipient)
                    Because this letter is addressed to yourself, your delivery address will also update.
                @endif
            </p>
            <form method="POST" action="{{ route('verify-email.confirm', ['code' => $code]) }}" class="pt-2">
                @csrf
                <x-ui.button type="submit" variant="primary" size="lg">
                    Confirm new email address
                </x-ui.button>
            </form>
        </section>
    @endif
</div>
@endsection

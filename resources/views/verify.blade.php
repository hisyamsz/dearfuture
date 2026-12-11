@extends('layouts.public')

@section('title', 'Confirm and seal your letter | DearFuture')

@section('content')
@php
    $paperTheme = \App\Enums\PaperTheme::fromQuery($letter['paper_theme'] ?? null);
    $sealAsset = $paperTheme === \App\Enums\PaperTheme::BotanicalSage
        ? '/assets/plates/wax-seal-olive.png'
        : '/assets/plates/wax-seal-crimson.png';
    $state = $letter['state'] ?? 'pending';
@endphp

<div class="max-w-2xl mx-auto">
    @if ($state === 'expired')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">Confirmation link expired</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                This confirmation link has expired. Write a new letter to try again. DearFuture deletes unconfirmed letters after 24 hours.
            </p>
            <div class="pt-2">
                <x-ui.button :href="route('write')" variant="primary" size="lg">Write a new letter</x-ui.button>
            </div>
        </section>
    @elseif ($state === 'sealed')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <img src="{{ $sealAsset }}" alt="Sealed wax stamp" class="w-16 h-16 object-contain">

            <div>
                <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Your letter is sealed and on its way.</h1>
                <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
                    We emailed your private manage link to <strong>{{ $letter['sender_email'] }}</strong>. Keep that email in case your address changes before arrival day.
                </p>
            </div>

            <x-verify.delivery-details :letter="$letter" :paper-theme="$paperTheme" />

            <p class="text-sm text-[#5C5C54] leading-relaxed">
                Once sealed, nobody can read or edit this letter before arrival day, including you and DearFuture.
            </p>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Confirm and seal your letter</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Click the button below to confirm <strong>{{ $letter['sender_email'] }}</strong> and seal your letter for scheduled delivery.
            </p>

            <x-verify.delivery-details :letter="$letter" :paper-theme="$paperTheme" />

            <x-ui.alert variant="info">
                Once sealed, nobody can read or edit your letter before arrival day.
            </x-ui.alert>

            <form method="POST" action="{{ route('verify.confirm', ['code' => $letter['code']]) }}" class="pt-2">
                @csrf
                <x-ui.button type="submit" variant="primary" size="lg">
                    Confirm and seal my letter
                </x-ui.button>
            </form>
        </section>
    @endif
</div>
@endsection

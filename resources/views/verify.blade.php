@extends('layouts.public')

@section('title', 'Confirm and seal your letter | DearFuture')

@section('content')
@php
    $paperTheme = \App\Enums\PaperTheme::fromQuery($letter['paper_theme'] ?? null);
    $sealAsset = $paperTheme === \App\Enums\PaperTheme::BotanicalSage
        ? '/assets/plates/wax-seal-olive.png'
        : '/assets/plates/wax-seal-crimson.png';
@endphp

<div class="max-w-2xl mx-auto">
    @if ($letter['status'] === 'expired')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">Confirmation link expired</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                This confirmation link has expired. Write a new letter to try again. DearFuture deletes unconfirmed letters after 24 hours.
            </p>
            <div class="pt-2">
                <x-ui.button :href="route('write')" variant="primary" size="lg">Write a new letter</x-ui.button>
            </div>
        </section>
    @elseif ($letter['status'] === 'scheduled')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <img src="{{ $sealAsset }}" alt="Sealed wax stamp" class="w-16 h-16 object-contain">

            <div>
                <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Your letter is sealed and on its way.</h1>
                <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
                    We emailed your private manage link to <strong>{{ $letter['sender_email'] }}</strong>. Keep that email in case your address changes before arrival day.
                </p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 border-t border-b border-[#E2E1D8] text-sm">
                <div>
                    <dt class="text-[#767676]">Scheduled delivery</dt>
                    <dd class="mt-1 text-[#0B192F] font-medium tabular-nums">
                        @if (($letter['schedule_mode'] ?? 'exact') === 'surprise')
                            {{ $letter['surprise_window'] }} (exact day hidden)
                        @else
                            {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-[#767676]">Paper style</dt>
                    <dd class="mt-1 text-[#0B192F] font-medium">{{ $paperTheme->label() }}</dd>
                </div>
            </dl>

            <p class="text-sm text-[#5C5C54] leading-relaxed">
                Once sealed, nobody can read or edit this letter before arrival day, including you and DearFuture.
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <x-ui.button :href="route('manage', ['code' => $letter['code']])" variant="primary" size="md">
                    Open private manage page
                </x-ui.button>
                <x-ui.button :href="route('open', ['code' => 'sample-countdown'])" variant="secondary" size="md">
                    See sealed envelope preview
                </x-ui.button>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Check your inbox to seal your letter</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                We sent a confirmation link to <strong>{{ $letter['sender_email'] }}</strong>. Open that email and click the link within 24 hours to seal and schedule your letter.
            </p>

            <x-ui.alert variant="info">
                If you do not confirm within 24 hours, DearFuture deletes this draft so no unconfirmed letter gets sent.
            </x-ui.alert>

            <form method="POST" action="{{ route('verify.confirm', ['code' => $letter['code']]) }}" class="pt-2 flex flex-wrap items-center gap-4">
                @csrf
                <x-ui.button type="submit" variant="primary" size="lg">
                    Simulate clicking confirmation link
                </x-ui.button>
                <a href="{{ route('verify', ['code' => $letter['code'], 'state' => 'expired']) }}" class="text-sm text-[#6E6E66] underline hover:text-[#0B192F]">
                    Preview expired link state
                </a>
            </form>
        </section>
    @endif
</div>
@endsection

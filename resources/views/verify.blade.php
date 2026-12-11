@extends('layouts.public')

@section('title', 'Confirm and seal your letter — DearFuture')

@section('content')
<div class="max-w-2xl mx-auto">
    @if ($letter['status'] === 'expired')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">This confirmation link has expired.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                This confirmation link has expired. Write a new letter to try again. Unconfirmed letters are automatically removed after 24 hours so nothing sits waiting unsealed.
            </p>
            <div class="pt-2">
                <a href="/write" class="inline-flex px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline hover:bg-[#132952]">Write a new letter</a>
            </div>
        </section>
    @elseif ($letter['status'] === 'scheduled')
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <img src="/assets/plates/wax-seal-crimson.png" alt="Sealed wax stamp" class="w-16 h-16 object-contain">

            <div>
                <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Your letter is sealed and on its way.</h1>
                <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
                    We have emailed your private manage link to <strong>{{ $letter['sender_email'] }}</strong>. Keep that email safe in case your address changes before arrival day.
                </p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 border-t border-b border-[#E2E1D8] text-sm">
                <div>
                    <dt class="text-[#767676]">Scheduled delivery</dt>
                    <dd class="mt-1 text-[#0B192F] font-medium">
                        @if ($letter['schedule_mode'] === 'surprise')
                            {{ $letter['surprise_window'] }} (exact day hidden)
                        @else
                            {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-[#767676]">Paper style</dt>
                    <dd class="mt-1 text-[#0B192F] font-medium capitalize">{{ str_replace('-', ' ', $letter['paper_theme']) }}</dd>
                </div>
            </dl>

            <p class="text-sm text-[#5C5C54] leading-relaxed">
                Once sealed, nobody — including you and DearFuture — can read or edit the letter before arrival day.
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('manage', ['code' => $letter['code']]) }}" class="inline-flex px-5 py-2.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-sm no-underline hover:bg-[#132952]">Open private manage page</a>
                <a href="/open/sample-countdown" class="inline-flex px-5 py-2.5 rounded-[7px] border border-[#4F5765] text-[#142238] text-sm no-underline hover:bg-[#EFECE0]">See sealed envelope preview</a>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
            <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Check your inbox to seal your letter</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                We just sent a confirmation link to <strong>{{ $letter['sender_email'] }}</strong>. Open that email and click the link within 24 hours to lock and schedule your letter.
            </p>

            <div class="p-4 rounded-lg bg-[#F4F3E7] border border-[#DDD9C8] text-sm text-[#5A5A52] leading-relaxed">
                If you do not confirm within 24 hours, this draft is automatically removed so no unconfirmed letter is ever delivered.
            </div>

            <form method="POST" action="{{ route('verify.confirm', ['code' => $letter['code']]) }}" class="pt-2 flex flex-wrap items-center gap-3">
                @csrf
                <button type="submit" class="inline-flex px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] hover:bg-[#132952] cursor-pointer">
                    Simulate clicking confirmation link
                </button>
                <a href="{{ route('verify', ['code' => $letter['code'], 'state' => 'expired']) }}" class="text-sm text-[#6E6E66] underline">Preview expired link state</a>
            </form>
        </section>
    @endif
</div>
@endsection

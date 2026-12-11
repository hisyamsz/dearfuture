@extends('layouts.public')

@section('title', 'Check your inbox | DearFuture')

@section('content')
<div class="max-w-2xl mx-auto">
    <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6 shadow-[0_12px_34px_rgba(14,25,44,0.07)]">
        <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Check your inbox to seal your letter</h1>

        @if (! empty($sentEmail))
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                We sent a confirmation link to <strong>{{ $sentEmail }}</strong>. Open that email and click the link within 24 hours to seal and schedule your letter.
            </p>
        @else
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                We sent a confirmation link to your email address. Open that email and click the link within 24 hours to seal and schedule your letter.
            </p>
        @endif

        <x-ui.alert variant="info">
            If you do not confirm within 24 hours, DearFuture deletes this draft so no unconfirmed letter gets sent.
        </x-ui.alert>

        <div class="pt-2">
            <x-ui.button :href="route('home')" variant="secondary" size="md">Return home</x-ui.button>
        </div>
    </section>
</div>
@endsection

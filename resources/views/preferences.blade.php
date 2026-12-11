@extends('layouts.public')

@section('title', 'Email preferences | DearFuture')

@section('content')
<div class="max-w-xl mx-auto">
    @if (session('opted_out'))
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">You will not receive letters from DearFuture.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                We added your email address to the opt-out list. DearFuture will block future letters to your address and skip any scheduled ones.
            </p>
            <div class="pt-2">
                <a href="{{ route('home') }}" class="text-sm text-[#0B192F] underline hover:text-[#8B292B]">Return to DearFuture</a>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6">
            <h1 class="font-serif text-3xl text-[#0B192F]">Do not send me letters from DearFuture</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Confirm below to stop receiving letters from DearFuture. One click blocks all current and future deliveries to your email address.
            </p>
            <form method="POST" action="{{ route('preferences.confirm', ['code' => $code]) }}" class="flex flex-wrap gap-3 pt-2">
                @csrf
                <x-ui.button type="submit" variant="primary" size="lg">Confirm opt-out</x-ui.button>
                <x-ui.button :href="route('home')" variant="muted" size="lg">Never mind</x-ui.button>
            </form>
        </section>
    @endif
</div>
@endsection

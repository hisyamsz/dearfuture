@extends('layouts.public')

@section('title', 'Email preferences — DearFuture')

@section('content')
<div class="max-w-xl mx-auto">
    @if (session('opted_out'))
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">You will not receive letters from DearFuture.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Your email address has been added to our opt-out list. Any scheduled letters addressed to you will not be sent, and nobody can schedule future letters to your address.
            </p>
            <div class="pt-2">
                <a href="/" class="text-sm text-[#0B192F] underline">Return to DearFuture</a>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6">
            <h1 class="font-serif text-3xl text-[#0B192F]">Do not send me letters from DearFuture</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Confirm below if you never want to receive future letters at your email address. This takes one click and blocks all future deliveries immediately.
            </p>
            <form method="POST" action="{{ route('preferences.confirm', ['code' => $code]) }}" class="flex flex-wrap gap-3 pt-2">
                @csrf
                <button type="submit" class="px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] hover:bg-[#132952] cursor-pointer">
                    Confirm opt-out
                </button>
                <a href="/" class="px-5 py-3 rounded-[7px] border border-[#C9C9BE] text-[#4C4B48] text-[15px] no-underline hover:bg-[#EFECE0]">Never mind</a>
            </form>
        </section>
    @endif
</div>
@endsection

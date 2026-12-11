@extends('layouts.public')

@section('title', 'Privacy | DearFuture')

@section('content')
<article class="max-w-3xl mx-auto space-y-12">
    <header class="pb-8 border-b border-[#DFDFD7]">
        <h1 class="font-serif text-3xl sm:text-5xl leading-[1.15] text-[#0B192F]">Why nobody can read your private letters</h1>
        <p class="mt-4 text-[17px] text-[#4C4B48] leading-relaxed max-w-[62ch]">
            Your letters belong to you and the person you write to. DearFuture seals every letter until arrival day and hides letter text from staff.
        </p>
    </header>

    <section class="space-y-4">
        <h2 class="font-serif text-2xl text-[#0B192F]">Every saved letter is sealed with a private lock</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            By default, DearFuture locks your letter title, text, photos, mood, and reflection answer before saving it for scheduled delivery. Nobody working at DearFuture can open or read your letter. Our operations tools show delivery status only and exclude all letter contents.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">Optional secret phrase lock</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            For an extra lock, turn on "Add a secret phrase" while writing. Your browser locks the letter and any photos you attach with your phrase before sending anything. DearFuture never sees or saves your phrase, so nobody can recover it if you forget it. Add a hint or choose a phrase you will remember.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">No peeking before arrival day</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Opening a letter link before its scheduled arrival day shows only a sealed envelope and either a countdown or a Surprise Date note. DearFuture sends zero letter text to the page until arrival day begins.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">Permanent deletion and one-click opt-out</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            You can cancel a sealed letter anytime before delivery from your private manage link, or delete a delivered letter from your sender link. Both actions remove the saved letter, its photos, and all of its private links forever. Recipients can also opt out of future DearFuture emails in one click.
        </p>
    </section>

    <div class="pt-8 border-t border-[#DFDFD7]">
        <x-ui.button :href="route('write')" variant="primary" size="lg">Write a private letter</x-ui.button>
    </div>
</article>
@endsection

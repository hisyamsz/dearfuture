@extends('layouts.public')

@section('title', 'Privacy — DearFuture')

@section('content')
<article class="max-w-3xl mx-auto space-y-12">
    <header class="pb-8 border-b border-[#DFDFD7]">
        <h1 class="font-serif text-3xl sm:text-5xl leading-[1.15] text-[#0B192F]">Why nobody can read your private letters</h1>
        <p class="mt-4 text-[17px] text-[#4C4B48] leading-relaxed max-w-[62ch]">
            Personal letters belong only to the person who wrote them and the person they were addressed to. DearFuture is designed from top to bottom so your words stay sealed and out of sight.
        </p>
    </header>

    <section class="space-y-4">
        <h2 class="font-serif text-2xl text-[#0B192F]">Every saved letter is sealed with a private lock</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            By default, DearFuture seals your letter title, body, mood, and reflection answer before keeping it for scheduled delivery. Nobody working at DearFuture can open or read your letter — our operations tools are built to check delivery status without ever showing letter contents.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">Optional secret phrase lock</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            If you want an extra layer of privacy, turn on &ldquo;Add a secret phrase&rdquo; while writing. Your browser locks the letter with your phrase before it ever leaves your device. DearFuture never sees or saves your phrase, which also means nobody can recover it if it is forgotten — so keep a gentle hint or choose something memorable.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">Zero peeking before arrival day</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Opening a letter link before its scheduled arrival day shows only a sealed envelope and either a countdown or a Surprise Date note. Your letter&rsquo;s words are never sent to the page until arrival day actually begins.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">Permanent deletion and one-click opt-out</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            You can cancel a sealed letter anytime before delivery from your private manage link, or permanently delete a delivered letter from your sender letter link. Both remove the saved letter and all of its private links forever. Recipients can also opt out of future DearFuture emails in one click.
        </p>
    </section>

    <div class="pt-8 border-t border-[#DFDFD7]">
        <a href="/write" class="inline-flex px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline hover:bg-[#132952]">Write a private letter</a>
    </div>
</article>
@endsection

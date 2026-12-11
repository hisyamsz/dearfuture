@extends('layouts.public')

@section('title', 'How it works — DearFuture')

@section('content')
<article class="max-w-3xl mx-auto space-y-12">
    <header class="pb-8 border-b border-[#DFDFD7]">
        <h1 class="font-serif text-3xl sm:text-5xl leading-[1.15] text-[#0B192F]">How DearFuture works</h1>
        <p class="mt-4 text-[17px] text-[#4C4B48] leading-relaxed max-w-[62ch]">
            Writing a letter to the future should feel as quiet and simple as sitting down with paper and ink. There are no accounts to remember and no feeds to scroll through.
        </p>
    </header>

    <section class="space-y-4">
        <h2 class="font-serif text-2xl text-[#0B192F]">1. Write your letter and choose your paper</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Decide whether you are writing to yourself or to someone else. Pick one of four paper styles — Classic Ivory, Midnight Ink, Botanical Sage, or Vintage Postcard — and add an optional title or Today&rsquo;s snapshot capturing your mood and one small memory.
        </p>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Choose an exact arrival date starting tomorrow up to ten years ahead, or choose a Surprise Date window such as six to twelve months from now. With a Surprise Date, DearFuture selects a single day inside your window and keeps it hidden until the morning your letter arrives.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">2. Confirm your email to seal it</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            When you finish writing, we email a confirmation link to your address. Clicking it within 24 hours seals your letter and sends you a private manage link. That manage link lets you update your email address, change the recipient address, or cancel and delete the letter before delivery — without ever letting anyone peek inside.
        </p>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            If you are writing to someone else, they receive zero emails before arrival day so the surprise stays completely untouched. We also require your name on letters sent to other people so nobody receives anonymous messages.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">3. Open the wax seal on arrival day</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            On the scheduled morning, we send a calm sealed-envelope email with a personal letter link. We never place your letter&rsquo;s words inside the email itself. Opening the link lets you break the wax seal, enter your optional secret phrase if you set one, read on your chosen paper, and print or save a clean PDF copy.
        </p>
    </section>

    <div class="pt-8 border-t border-[#DFDFD7] flex flex-wrap items-center gap-4">
        <a href="/write" class="inline-flex px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] no-underline hover:bg-[#132952]">Write a letter</a>
        <a href="/privacy" class="text-[15px] text-[#0B192F] underline">Read our privacy promise</a>
    </div>
</article>
@endsection

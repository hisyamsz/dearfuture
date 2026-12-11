@extends('layouts.public')

@section('title', 'How it works | DearFuture')

@section('content')
<article class="max-w-3xl mx-auto space-y-12">
    <header class="pb-8 border-b border-[#DFDFD7]">
        <h1 class="font-serif text-3xl sm:text-5xl leading-[1.15] text-[#0B192F]">How DearFuture works</h1>
        <p class="mt-4 text-[17px] text-[#4C4B48] leading-relaxed max-w-[62ch]">
            Write a letter for a future date without creating an account. Confirm your email once, and DearFuture holds the sealed letter until arrival day.
        </p>
    </header>

    <section class="space-y-4">
        <h2 class="font-serif text-2xl text-[#0B192F]">1. Write your letter and choose your paper</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Write to yourself or to someone else. Pick from four paper styles: Classic Ivory, Midnight Ink, Botanical Sage, or Vintage Postcard. You can also add a title, your current mood, and an answer to a short reflection question.
        </p>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            Choose an exact arrival date starting tomorrow up to ten years ahead, or pick a Surprise Date window such as six to twelve months from now. With a Surprise Date, DearFuture picks one day inside your window and hides it until the morning your letter arrives.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">2. Confirm your email to seal it</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            After you submit the form, we email a confirmation link to your address. Click it within 24 hours to seal your letter and receive a private manage link. That manage link lets you update your email address, change the recipient address, or cancel and delete the letter before delivery. Nobody can view or edit the letter after you seal it.
        </p>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            When you write to someone else, they receive zero emails before arrival day so nothing gives away the surprise. Letters to another person require your name so nobody receives anonymous messages.
        </p>
    </section>

    <section class="space-y-4 pt-6 border-t border-[#DFDFD7]">
        <h2 class="font-serif text-2xl text-[#0B192F]">3. Open the wax seal on arrival day</h2>
        <p class="text-[16px] text-[#4C4B48] leading-[1.8] max-w-[65ch]">
            On the scheduled morning, we send a sealed-envelope email with your personal letter link. We never include your letter text inside the email. Open the link to break the wax seal, enter your secret phrase if you set one, read on your chosen paper, and save your letter as an image (PNG, JPG, or WebP).
        </p>
    </section>

    <div class="pt-8 border-t border-[#DFDFD7] flex flex-wrap items-center gap-4">
        <x-ui.button :href="route('write')" variant="primary" size="lg">Write a letter</x-ui.button>
        <a href="{{ route('privacy') }}" class="text-[15px] text-[#0B192F] underline hover:text-[#8B292B]">Read our privacy promise</a>
    </div>
</article>
@endsection

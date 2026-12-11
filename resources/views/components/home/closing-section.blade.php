<section class="relative z-10 max-w-5xl mx-auto pt-20 pb-14 lg:pt-24 lg:pb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pb-16 border-b border-[#DFDFD7]">
        <div>
            <h2 class="font-serif text-2xl text-[#0B192F]">Write to your future self</h2>
            <p class="mt-3 text-[15.5px] text-[#4C4B48] leading-relaxed">
                Write down your mood and a memory from today, then open the letter on a future birthday or a surprise morning years from now.
            </p>
        </div>
        <div>
            <h2 class="font-serif text-2xl text-[#0B192F]">Send a surprise letter to someone else</h2>
            <p class="mt-3 text-[15.5px] text-[#4C4B48] leading-relaxed">
                The recipient gets zero emails before arrival day, so nothing spoils the surprise. Letters to another person always include your name, never anonymous, and recipients can opt out in one click.
            </p>
        </div>
    </div>

    <div class="pt-16 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
            <h2 class="font-serif text-3xl text-[#0B192F]">Ready to write your letter?</h2>
            <p class="mt-2 text-[15.5px] text-[#4C4B48]">No account and no subscription required.</p>
        </div>
        <x-ui.button :href="route('write')" variant="primary" size="xl" class="shrink-0">
            Write a letter
        </x-ui.button>
    </div>
</section>

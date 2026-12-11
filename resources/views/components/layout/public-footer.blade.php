<div class="no-print relative z-10 w-full mt-auto px-5 sm:px-10 lg:px-14">
    <footer {{ $attributes->merge([
        'class' => 'w-full max-w-5xl mx-auto border-t border-[#DFDFD7] pt-8 pb-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#6E6E66]',
    ]) }}>
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#6E6E66] hover:text-[#0B192F] no-underline transition-colors">
            <img src="/assets/plates/brand-emblem.png" alt="" aria-hidden="true" class="w-7 h-7 object-contain">
            <span>DearFuture &middot; Private letters across time</span>
        </a>

        <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="Footer">
            <a href="{{ route('home') }}" class="hover:text-[#0B192F] no-underline">Home</a>
            <a href="{{ route('write') }}" class="hover:text-[#0B192F] no-underline">Write a letter</a>
            <a href="{{ route('how-it-works') }}" class="hover:text-[#0B192F] no-underline">How it works</a>
            <a href="{{ route('privacy') }}" class="hover:text-[#0B192F] no-underline">Privacy</a>
            <a href="{{ route('open', ['code' => 'sample-30th-birthday']) }}" class="hover:text-[#0B192F] no-underline">Sample letter</a>
        </nav>
    </footer>
</div>

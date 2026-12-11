@props([
    'queue',
])

<div {{ $attributes->merge(['class' => 'rounded-lg bg-white border border-[#E2E2DA] p-6 flex flex-col justify-between']) }}>
    <div>
        <h2 class="font-serif text-xl text-[#0B192F]">Queue &amp; scheduler health</h2>
        <dl class="mt-5 divide-y divide-[#ECECE6] text-sm">
            <div class="py-3 flex items-center justify-between">
                <dt class="text-[#6E6E66]">Pending mail jobs</dt>
                <dd class="font-mono text-[#0B192F] tabular-nums">{{ $queue['pending_jobs'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-[#6E6E66]">Failed mail jobs</dt>
                <dd class="font-mono text-[#8B292B] tabular-nums">{{ $queue['failed_jobs'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-[#6E6E66]">Due-letter dispatcher</dt>
                <dd class="text-[#294D32]">{{ $queue['last_dispatch_run'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-[#6E6E66]">24h cleanup sweep</dt>
                <dd class="text-[#4C4B48]">{{ $queue['last_cleanup_run'] }}</dd>
            </div>
        </dl>
    </div>

    <p class="mt-6 pt-4 border-t border-[#ECECE6] text-xs text-[#6E6E66] leading-relaxed">
        Dashboard queries never select encrypted columns or secret phrase hints.
    </p>
</div>

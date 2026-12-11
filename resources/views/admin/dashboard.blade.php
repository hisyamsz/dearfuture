@extends('layouts.admin')

@section('title', 'Operations overview — DearFuture Admin')

@section('content')
<div class="space-y-8">
    <header class="flex flex-wrap items-end justify-between gap-4 pb-5 border-b border-[#E2E2DA]">
        <div>
            <h1 class="font-serif text-3xl text-[#0B192F]">Operations overview</h1>
            <p class="mt-1 text-sm text-[#5C5E64]">Aggregate delivery totals, trends, and queue health. Sample operational figures shown for design preview.</p>
        </div>
        <a href="/admin/deliveries?status=failed" class="px-4 py-2 rounded-md bg-[#0B192F] text-white text-sm no-underline hover:bg-[#172C4D]">Review failed deliveries ({{ $metrics['failed'] }})</a>
    </header>

    {{-- Aggregate Totals --}}
    <section class="grid grid-cols-2 md:grid-cols-5 gap-4" aria-label="Letter volume totals">
        <div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
            <div class="text-xs text-[#6E6E66]">Scheduled</div>
            <div class="mt-2 font-serif text-3xl text-[#0B192F] tabular-nums">{{ number_format($metrics['scheduled']) }}</div>
        </div>
        <div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
            <div class="text-xs text-[#6E6E66]">Pending verification</div>
            <div class="mt-2 font-serif text-3xl text-[#0B192F] tabular-nums">{{ number_format($metrics['pending_verification']) }}</div>
        </div>
        <div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
            <div class="text-xs text-[#6E6E66]">Delivered</div>
            <div class="mt-2 font-serif text-3xl text-[#294D32] tabular-nums">{{ number_format($metrics['delivered']) }}</div>
        </div>
        <div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
            <div class="text-xs text-[#6E6E66]">Failed</div>
            <div class="mt-2 font-serif text-3xl text-[#8B292B] tabular-nums">{{ number_format($metrics['failed']) }}</div>
        </div>
        <div class="rounded-lg bg-white border border-[#E2E2DA] p-5">
            <div class="text-xs text-[#6E6E66]">Canceled</div>
            <div class="mt-2 font-serif text-3xl text-[#5C5E64] tabular-nums">{{ number_format($metrics['canceled']) }}</div>
        </div>
    </section>

    {{-- Charts & Queue Health --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 rounded-lg bg-white border border-[#E2E2DA] p-6">
            <div class="flex items-center justify-between gap-4 mb-6">
                <h2 class="font-serif text-xl text-[#0B192F]">Weekly creation &amp; delivery volume</h2>
                <div class="flex items-center gap-4 text-xs text-[#5C5E64]">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#0B192F]"></span>Created</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#8092AB]"></span>Delivered</span>
                </div>
            </div>

            {{-- Clean data-driven bar chart --}}
            <div class="grid grid-cols-7 gap-3 items-end h-52 pt-4 border-b border-[#E8E8E2]">
                @foreach ($dailySeries as $day)
                    <div class="flex flex-col items-center justify-end h-full gap-1.5">
                        <div class="w-full flex items-end justify-center gap-1.5 h-40">
                            <div class="w-4 rounded-t bg-[#0B192F]" style="height: {{ round(($day['created'] / 140) * 100) }}%;" title="{{ $day['label'] }} created: {{ $day['created'] }}"></div>
                            <div class="w-4 rounded-t bg-[#8092AB]" style="height: {{ round(($day['delivered'] / 140) * 100) }}%;" title="{{ $day['label'] }} delivered: {{ $day['delivered'] }}"></div>
                        </div>
                        <span class="text-xs text-[#6E6E66] pb-2">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 rounded-lg bg-white border border-[#E2E2DA] p-6 flex flex-col justify-between">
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
                Zero encrypted columns or secret phrase hints are selected in dashboard queries.
            </p>
        </div>
    </section>
</div>
@endsection

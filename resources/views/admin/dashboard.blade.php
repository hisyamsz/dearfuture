@extends('layouts.admin')

@section('title', 'Operations overview | DearFuture Admin')

@section('content')
<div class="space-y-8">
    <header class="flex flex-wrap items-end justify-between gap-4 pb-5 border-b border-[#E2E2DA]">
        <div>
            <h1 class="font-serif text-3xl text-[#0B192F]">Operations overview</h1>
            <p class="mt-1 text-sm text-[#5C5E64]">Aggregate delivery totals, trends, and queue health. Sample operational figures shown for design preview.</p>
        </div>
        <x-ui.button :href="route('admin.deliveries', ['status' => 'failed'])" variant="admin" size="sm">
            Review failed deliveries ({{ $metrics['failed'] }})
        </x-ui.button>
    </header>

    <section class="grid grid-cols-2 md:grid-cols-5 gap-4" aria-label="Letter volume totals">
        <x-admin.metric-card label="Scheduled" :value="$metrics['scheduled']" />
        <x-admin.metric-card label="Pending verification" :value="$metrics['pending_verification']" />
        <x-admin.metric-card label="Delivered" :value="$metrics['delivered']" tone="delivered" />
        <x-admin.metric-card label="Failed" :value="$metrics['failed']" tone="failed" />
        <x-admin.metric-card label="Canceled" :value="$metrics['canceled']" tone="muted" />
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <x-admin.volume-chart :series="$dailySeries" class="lg:col-span-8" />
        <x-admin.queue-health-panel :queue="$queue" class="lg:col-span-4" />
    </section>
</div>
@endsection

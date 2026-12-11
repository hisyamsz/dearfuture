@extends('layouts.admin')

@section('title', 'Deliveries monitor | DearFuture Admin')

@section('content')
<div class="space-y-6" x-data="adminDeliveries()">
    <header class="flex flex-wrap items-end justify-between gap-4 pb-5 border-b border-[#E2E2DA]">
        <div>
            <h1 class="font-serif text-3xl text-[#0B192F]">Deliveries monitor</h1>
            <p class="mt-1 text-sm text-[#5C5E64]">Metadata projection only. Shows opaque reference codes, masked addresses, lock mode, and delivery status with zero letter content.</p>
        </div>
        <div class="flex flex-wrap gap-1.5 text-xs" role="navigation" aria-label="Filter deliveries by status">
            @foreach ($filterLabels as $key => $label)
                <a
                    href="{{ route('admin.deliveries', ['status' => $key]) }}"
                    class="px-3 py-1.5 rounded-md border no-underline transition-colors {{ $statusFilter === $key ? 'bg-[#0B192F] text-white border-[#0B192F]' : 'bg-white text-[#4C4B48] border-[#D4D4CC] hover:border-[#0B192F]' }}"
                >{{ $label }}</a>
            @endforeach
        </div>
    </header>

    <div class="rounded-lg bg-white border border-[#E2E2DA] overflow-x-auto">
        @if (count($rows) === 0)
            <div class="p-10">
                <x-ui.empty-state
                    title="No deliveries match this filter"
                    description="Switch back to All deliveries or check another operational status."
                >
                    <x-ui.button :href="route('admin.deliveries')" variant="admin" size="sm">View all deliveries</x-ui.button>
                </x-ui.empty-state>
            </div>
        @else
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E2DA] text-xs uppercase tracking-[0.06em] text-[#6E6E66] bg-[#FAF9F5]">
                        <th class="py-3.5 px-4 font-normal">Reference</th>
                        <th class="py-3.5 px-4 font-normal">Masked sender</th>
                        <th class="py-3.5 px-4 font-normal">Masked recipient</th>
                        <th class="py-3.5 px-4 font-normal">Lock mode</th>
                        <th class="py-3.5 px-4 font-normal">Scheduled</th>
                        <th class="py-3.5 px-4 font-normal">Status</th>
                        <th class="py-3.5 px-4 font-normal text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECECE6]">
                    @foreach ($rows as $row)
                        <x-admin.delivery-row :row="$row" />
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

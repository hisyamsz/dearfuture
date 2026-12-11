@extends('layouts.admin')

@section('title', 'Deliveries monitor — DearFuture Admin')

@section('content')
<div class="space-y-6" x-data="{ retried: [] }">
    <header class="flex flex-wrap items-end justify-between gap-4 pb-5 border-b border-[#E2E2DA]">
        <div>
            <h1 class="font-serif text-3xl text-[#0B192F]">Deliveries monitor</h1>
            <p class="mt-1 text-sm text-[#5C5E64]">Metadata projection only: opaque reference codes, masked addresses, lock mode, and delivery status. Zero letter content.</p>
        </div>
        <div class="flex flex-wrap gap-1.5 text-xs">
            @foreach (['all' => 'All', 'scheduled' => 'Scheduled', 'failed' => 'Failed', 'delivered' => 'Delivered', 'suppressed_opt_out' => 'Suppressed', 'pending_verification' => 'Pending'] as $key => $label)
                <a
                    href="/admin/deliveries?status={{ $key }}"
                    class="px-3 py-1.5 rounded-md border no-underline {{ $statusFilter === $key ? 'bg-[#0B192F] text-white border-[#0B192F]' : 'bg-white text-[#4C4B48] border-[#D4D4CC] hover:border-[#0B192F]' }}"
                >{{ $label }}</a>
            @endforeach
        </div>
    </header>

    <div class="rounded-lg bg-white border border-[#E2E2DA] overflow-x-auto">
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
                    <tr class="hover:bg-[#FAF9F5]">
                        <td class="py-3.5 px-4 font-mono text-xs text-[#0B192F]">{{ $row['ref'] }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $row['sender'] }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $row['recipient'] }}</td>
                        <td class="py-3.5 px-4 text-[#4C4B48]">{{ $row['mode'] }}</td>
                        <td class="py-3.5 px-4 text-[#4C4B48] tabular-nums">{{ $row['scheduled'] }}</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded text-xs {{ match($row['status']) {
                                'failed' => 'bg-[#FDF0F0] text-[#8B292B]',
                                'delivered' => 'bg-[#EDF5EE] text-[#264D2C]',
                                'suppressed_opt_out' => 'bg-[#F5F1E6] text-[#6E5625]',
                                default => 'bg-[#EEF1F5] text-[#283B54]'
                            } }}">
                                {{ str_replace('_', ' ', $row['status']) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            @if ($row['status'] === 'failed')
                                <button
                                    type="button"
                                    @click="if (!retried.includes('{{ $row['ref'] }}')) retried.push('{{ $row['ref'] }}')"
                                    x-text="retried.includes('{{ $row['ref'] }}') ? 'Retry queued' : 'Retry delivery'"
                                    :class="retried.includes('{{ $row['ref'] }}') ? 'text-[#264D2C] border-[#B6CEB8]' : 'text-[#0B192F] border-[#C9C9BE] hover:bg-[#0B192F] hover:text-white'"
                                    class="px-3 py-1 rounded border text-xs transition-colors cursor-pointer"
                                ></button>
                            @else
                                <span class="text-xs text-[#9B9B94]">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

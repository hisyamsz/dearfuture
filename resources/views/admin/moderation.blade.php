@extends('layouts.admin')

@section('title', 'Safety & moderation | DearFuture Admin')

@section('content')
<div class="space-y-8" x-data="adminModeration()">
    <header class="pb-5 border-b border-[#E2E2DA]">
        <h1 class="font-serif text-3xl text-[#0B192F]">Safety &amp; moderation</h1>
        <p class="mt-1 text-sm text-[#5C5E64]">Exact-email HMAC hash lookup, abuse reports, blocklist, and recipient opt-outs. Admin views never store or display letter contents.</p>
    </header>

    <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
        <h2 class="font-serif text-xl text-[#0B192F]">Exact-email hash lookup</h2>
        <p class="text-sm text-[#5C5E64]">Enter an exact full email address to compute its HMAC-SHA256 hash and locate matching delivery references or opt-out state.</p>
        <form @submit.prevent="runHashLookup()" class="flex flex-col sm:flex-row gap-3">
            <label for="moderation_lookup_email" class="sr-only">Exact email address</label>
            <x-ui.input
                id="moderation_lookup_email"
                type="email"
                surface="admin"
                x-model="lookupEmail"
                required
                placeholder="exact-address@example.com"
                class="flex-1"
            />
            <x-ui.button type="submit" variant="admin" size="sm" class="shrink-0">Search by hash</x-ui.button>
        </form>
        <x-ui.alert x-show="lookupResult" x-cloak variant="success">
            <span x-text="lookupResult"></span>
        </x-ui.alert>
    </section>

    <section class="rounded-lg bg-white border border-[#E2E2DA] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E2DA]">
            <h2 class="font-serif text-xl text-[#0B192F]">Incoming abuse reports</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E2DA] text-xs uppercase tracking-[0.06em] text-[#6E6E66] bg-[#FAF9F5]">
                        <th class="py-3 px-4 font-normal">Report</th>
                        <th class="py-3 px-4 font-normal">Letter ref</th>
                        <th class="py-3 px-4 font-normal">Masked reporter</th>
                        <th class="py-3 px-4 font-normal">Reason</th>
                        <th class="py-3 px-4 font-normal">Status</th>
                        <th class="py-3 px-4 font-normal text-right">Received</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECECE6]">
                    @foreach ($reports as $report)
                        <tr>
                            <td class="py-3.5 px-4 font-mono text-xs text-[#0B192F]">{{ $report['id'] }}</td>
                            <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $report['letter_ref'] }}</td>
                            <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $report['reporter'] }}</td>
                            <td class="py-3.5 px-4 text-[#0B192F]">{{ $report['reason'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded text-xs {{ $report['status']->adminBadgeClasses() }}">{{ $report['status']->value }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right text-xs text-[#6E6E66]">{{ $report['created'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
            <h2 class="font-serif text-xl text-[#0B192F]">Email &amp; domain blocklist</h2>
            <form @submit.prevent="addBlocklistEntry()" class="flex gap-2">
                <label for="moderation_block_input" class="sr-only">Domain or full email</label>
                <x-ui.input
                    id="moderation_block_input"
                    type="text"
                    surface="admin"
                    x-model="blockInput"
                    placeholder="domain.example or full email"
                    class="flex-1"
                />
                <x-ui.button type="submit" variant="admin" size="xs" class="shrink-0">Block</x-ui.button>
            </form>
            <p x-show="blockListNotice" x-cloak x-text="blockListNotice" class="text-xs text-[#243822]" role="status"></p>
            <ul class="divide-y divide-[#ECECE6] text-sm">
                @foreach ($blocklist as $entry)
                    <li class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-mono text-xs text-[#0B192F]">{{ $entry['entry'] }}</div>
                            <div class="text-xs text-[#6E6E66]">{{ $entry['type'] }} &middot; {{ $entry['reason'] }}</div>
                        </div>
                        <span class="text-xs text-[#8E8E85]">{{ $entry['date'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
            <h2 class="font-serif text-xl text-[#0B192F]">Recipient opt-outs</h2>
            <p class="text-xs text-[#6E6E66]">Addresses that clicked "Do not send me letters from DearFuture".</p>
            <ul class="divide-y divide-[#ECECE6] text-sm">
                @foreach ($optOuts as $optOut)
                    <li class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-mono text-xs text-[#0B192F]">{{ $optOut['masked'] }}</div>
                            <div class="font-mono text-[11px] text-[#767676]">{{ $optOut['hash_prefix'] }}</div>
                        </div>
                        <span class="text-xs text-[#6E6E66] tabular-nums">{{ $optOut['opted_out_at'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
@endsection

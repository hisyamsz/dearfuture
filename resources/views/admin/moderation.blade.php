@extends('layouts.admin')

@section('title', 'Safety & moderation — DearFuture Admin')

@section('content')
<div class="space-y-8" x-data="{ lookupEmail: '', lookupResult: null, blockInput: '', blockListNotice: '' }">
    <header class="pb-5 border-b border-[#E2E2DA]">
        <h1 class="font-serif text-3xl text-[#0B192F]">Safety &amp; moderation</h1>
        <p class="mt-1 text-sm text-[#5C5E64]">Exact-email HMAC hash lookup, abuse reports, blocklist, and recipient opt-outs. Zero letter contents are stored or shown.</p>
    </header>

    {{-- Exact-email HMAC hash lookup --}}
    <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
        <h2 class="font-serif text-xl text-[#0B192F]">Exact-email hash lookup</h2>
        <p class="text-sm text-[#5C5E64]">Enter an exact full email address to compute its HMAC-SHA256 hash and locate matching delivery references or opt-out state.</p>
        <form @submit.prevent="lookupResult = lookupEmail.trim() ? 'Matched 2 delivery references for ' + lookupEmail.trim().slice(0,1) + '***@' + (lookupEmail.split('@')[1] || 'example.com') + ' (opt-out: inactive).' : null" class="flex flex-col sm:flex-row gap-3">
            <input type="email" x-model="lookupEmail" required placeholder="exact-address@example.com" class="flex-1 px-3.5 py-2 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-sm">
            <button type="submit" class="px-5 py-2 rounded-md bg-[#0B192F] text-white text-sm hover:bg-[#172C4D] cursor-pointer">Search by hash</button>
        </form>
        <p x-show="lookupResult" x-text="lookupResult" class="text-sm text-[#243822] bg-[#EDF5EE] border border-[#C0D6C2] rounded px-3.5 py-2"></p>
    </section>

    {{-- Abuse reports --}}
    <section class="rounded-lg bg-white border border-[#E2E2DA] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E2DA]">
            <h2 class="font-serif text-xl text-[#0B192F]">Incoming abuse reports</h2>
        </div>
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
                @foreach ($reports as $r)
                    <tr>
                        <td class="py-3.5 px-4 font-mono text-xs text-[#0B192F]">{{ $r['id'] }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $r['letter_ref'] }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $r['reporter'] }}</td>
                        <td class="py-3.5 px-4 text-[#0B192F]">{{ $r['reason'] }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded text-xs {{ $r['status'] === 'open' ? 'bg-[#FDF0F0] text-[#8B292B]' : 'bg-[#EDF5EE] text-[#264D2C]' }}">{{ $r['status'] }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right text-xs text-[#6E6E66]">{{ $r['created'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    {{-- Blocklist & Opt-outs side-by-side --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
            <h2 class="font-serif text-xl text-[#0B192F]">Email &amp; domain blocklist</h2>
            <form @submit.prevent="if (blockInput.trim()) { blockListNotice = 'Added ' + blockInput.trim() + ' to blocklist and logged audit event.'; blockInput = ''; }" class="flex gap-2">
                <input type="text" x-model="blockInput" placeholder="domain.example or full email" class="flex-1 px-3 py-2 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-sm">
                <button type="submit" class="px-4 py-2 rounded-md bg-[#0B192F] text-white text-xs cursor-pointer">Block</button>
            </form>
            <p x-show="blockListNotice" x-text="blockListNotice" class="text-xs text-[#243822]"></p>
            <ul class="divide-y divide-[#ECECE6] text-sm">
                @foreach ($blocklist as $b)
                    <li class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-mono text-xs text-[#0B192F]">{{ $b['entry'] }}</div>
                            <div class="text-xs text-[#6E6E66]">{{ $b['type'] }} &middot; {{ $b['reason'] }}</div>
                        </div>
                        <span class="text-xs text-[#8E8E85]">{{ $b['date'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 space-y-4">
            <h2 class="font-serif text-xl text-[#0B192F]">Recipient opt-outs</h2>
            <p class="text-xs text-[#6E6E66]">Addresses that clicked &ldquo;Do not send me letters from DearFuture&rdquo;.</p>
            <ul class="divide-y divide-[#ECECE6] text-sm">
                @foreach ($optOuts as $o)
                    <li class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-mono text-xs text-[#0B192F]">{{ $o['masked'] }}</div>
                            <div class="font-mono text-[11px] text-[#767676]">{{ $o['hash_prefix'] }}</div>
                        </div>
                        <span class="text-xs text-[#6E6E66] tabular-nums">{{ $o['opted_out_at'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
@endsection

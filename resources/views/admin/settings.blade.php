@extends('layouts.admin')

@section('title', 'Settings & audit log — DearFuture Admin')

@section('content')
<div class="space-y-8" x-data="{ saved: false, logSearch: '' }">
    <header class="pb-5 border-b border-[#E2E2DA]">
        <h1 class="font-serif text-3xl text-[#0B192F]">Settings &amp; audit log</h1>
        <p class="mt-1 text-sm text-[#5C5E64]">Configure scheduling limits, daily quotas, and maintenance mode. Every change writes an immutable audit entry.</p>
    </header>

    <section class="rounded-lg bg-white border border-[#E2E2DA] p-6 max-w-2xl space-y-5">
        <h2 class="font-serif text-xl text-[#0B192F]">System limits</h2>
        <form @submit.prevent="saved = true" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="max_years" class="block text-sm text-[#142238] mb-1">Maximum scheduling years</label>
                    <input id="max_years" type="number" min="1" max="50" value="{{ $settings['max_years'] }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-sm tabular-nums">
                </div>
                <div>
                    <label for="daily_quota" class="block text-sm text-[#142238] mb-1">Daily quota per email</label>
                    <input id="daily_quota" type="number" min="1" max="50" value="{{ $settings['daily_quota'] }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-sm tabular-nums">
                </div>
            </div>

            <label class="flex items-center gap-3 pt-1 cursor-pointer">
                <input type="checkbox" class="accent-[#0B192F]">
                <span class="text-sm text-[#142238]">Enable maintenance mode (pauses new letter submissions)</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="px-5 py-2 rounded-md bg-[#0B192F] text-white text-sm hover:bg-[#172C4D] cursor-pointer">Save limits</button>
                <span x-show="saved" class="text-sm text-[#264D2C]">Settings updated and recorded in audit log.</span>
            </div>
        </form>
    </section>

    <section class="rounded-lg bg-white border border-[#E2E2DA] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E2DA] flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-serif text-xl text-[#0B192F]">Immutable admin audit log</h2>
            <input type="search" x-model="logSearch" placeholder="Filter actions or targets..." class="px-3 py-1.5 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-xs w-56">
        </div>

        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-[#E2E2DA] text-xs uppercase tracking-[0.06em] text-[#6E6E66] bg-[#FAF9F5]">
                    <th class="py-3 px-4 font-normal">Timestamp</th>
                    <th class="py-3 px-4 font-normal">Admin</th>
                    <th class="py-3 px-4 font-normal">Action</th>
                    <th class="py-3 px-4 font-normal">Target reference</th>
                    <th class="py-3 px-4 font-normal text-right">IP address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECECE6]">
                @foreach ($auditLogs as $log)
                    <tr x-show="!logSearch || '{{ strtolower($log['action'].' '.$log['target'].' '.$log['admin']) }}'.includes(logSearch.toLowerCase())">
                        <td class="py-3 px-4 font-mono text-xs text-[#6E6E66] tabular-nums">{{ $log['time'] }}</td>
                        <td class="py-3 px-4 text-xs text-[#4C4B48]">{{ $log['admin'] }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-[#0B192F]">{{ $log['action'] }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-[#4C4B48]">{{ $log['target'] }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-right text-[#6E6E66] tabular-nums">{{ $log['ip'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>
@endsection

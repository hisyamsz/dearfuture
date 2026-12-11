@props([
    'row',
])

@php
    $status = $row['status'] instanceof \App\Enums\LetterStatus
        ? $row['status']
        : \App\Enums\LetterStatus::from((string) $row['status']);
@endphp

<tr class="hover:bg-[#FAF9F5]">
    <td class="py-3.5 px-4 font-mono text-xs text-[#0B192F]">{{ $row['ref'] }}</td>
    <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $row['sender'] }}</td>
    <td class="py-3.5 px-4 font-mono text-xs text-[#4C4B48]">{{ $row['recipient'] }}</td>
    <td class="py-3.5 px-4 text-[#4C4B48]">{{ $row['mode'] }}</td>
    <td class="py-3.5 px-4 text-[#4C4B48] tabular-nums">{{ $row['scheduled'] }}</td>
    <td class="py-3.5 px-4">
        <span class="inline-block px-2.5 py-0.5 rounded text-xs {{ $status->adminBadgeClasses() }}">
            {{ $status->adminLabel() }}
        </span>
    </td>
    <td class="py-3.5 px-4 text-right">
        @if ($status === \App\Enums\LetterStatus::Failed)
            <button
                type="button"
                @click="queueRetry(@js($row['ref']))"
                x-text="isRetried(@js($row['ref'])) ? 'Retry queued' : 'Retry delivery'"
                :class="isRetried(@js($row['ref']))
                    ? 'text-[#264D2C] border-[#B6CEB8]'
                    : 'text-[#0B192F] border-[#C9C9BE] hover:bg-[#0B192F] hover:text-white'"
                class="px-3 py-1 rounded border text-xs transition-colors cursor-pointer"
            ></button>
        @else
            <span class="text-xs text-[#9B9B94]" aria-label="No action">-</span>
        @endif
    </td>
</tr>

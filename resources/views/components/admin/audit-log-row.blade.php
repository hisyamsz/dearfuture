@props([
    'log',
])

@php
    $searchable = trim($log['action'].' '.$log['target'].' '.$log['admin']);
@endphp

<tr x-show="matchesLog(@js($searchable))">
    <td class="py-3 px-4 font-mono text-xs text-[#6E6E66] tabular-nums">{{ $log['time'] }}</td>
    <td class="py-3 px-4 text-xs text-[#4C4B48]">{{ $log['admin'] }}</td>
    <td class="py-3 px-4 font-mono text-xs text-[#0B192F]">{{ $log['action'] }}</td>
    <td class="py-3 px-4 font-mono text-xs text-[#4C4B48]">{{ $log['target'] }}</td>
    <td class="py-3 px-4 font-mono text-xs text-right text-[#6E6E66] tabular-nums">{{ $log['ip'] }}</td>
</tr>

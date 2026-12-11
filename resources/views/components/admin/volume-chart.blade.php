@props([
    'series',
    'title' => 'Weekly creation & delivery volume',
])

@php
    $maxValue = max(
        1,
        ...array_map(
            static fn (array $day): int => max((int) $day['created'], (int) $day['delivered']),
            $series
        )
    );
    $chartCeiling = (int) ceil($maxValue / 20) * 20;
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg bg-white border border-[#E2E2DA] p-6']) }}>
    <div class="flex items-center justify-between gap-4 mb-6">
        <h2 class="font-serif text-xl text-[#0B192F]">{{ $title }}</h2>
        <div class="flex items-center gap-4 text-xs text-[#5C5E64]">
            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#0B192F]"></span>Created</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#8092AB]"></span>Delivered</span>
        </div>
    </div>

    <div class="grid grid-cols-7 gap-3 items-end h-52 pt-4 border-b border-[#E8E8E2]">
        @foreach ($series as $day)
            <div class="flex flex-col items-center justify-end h-full gap-1.5">
                <div class="w-full flex items-end justify-center gap-1.5 h-40">
                    <div
                        class="w-4 rounded-t bg-[#0B192F]"
                        style="height: {{ round(($day['created'] / $chartCeiling) * 100) }}%;"
                        title="{{ $day['label'] }} created: {{ $day['created'] }}"
                    ></div>
                    <div
                        class="w-4 rounded-t bg-[#8092AB]"
                        style="height: {{ round(($day['delivered'] / $chartCeiling) * 100) }}%;"
                        title="{{ $day['label'] }} delivered: {{ $day['delivered'] }}"
                    ></div>
                </div>
                <span class="text-xs text-[#6E6E66] pb-2">{{ $day['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>

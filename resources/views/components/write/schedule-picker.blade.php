@props([
    'minDate',
    'maxDate',
    'deliveryHours',
    'surpriseWindows',
])

<fieldset class="space-y-5 pb-8 border-b border-[#DFDFD7]">
    <legend class="font-serif text-xl text-[#0B192F] mb-3">When should it arrive?</legend>

    <div class="flex flex-wrap gap-2">
        @foreach ([6 => '6 months', 12 => '1 year', 36 => '3 years', 60 => '5 years'] as $months => $label)
            <button
                type="button"
                @click="applyPreset({{ $months }})"
                class="px-3.5 py-2 rounded-md text-sm border border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838] transition-colors cursor-pointer"
            >{{ $label }}</button>
        @endforeach

        <button
            type="button"
            @click="scheduleMode = (scheduleMode === 'surprise' ? 'exact' : 'surprise')"
            :aria-pressed="scheduleMode === 'surprise'"
            :class="scheduleMode === 'surprise'
                ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]'
                : 'bg-[#FAF9F1] text-[#142238] border-[#C9C9BE] hover:border-[#081838]'"
            class="px-3.5 py-2 rounded-md text-sm border transition-colors cursor-pointer"
        >Surprise Date</button>
    </div>

    <div x-show="scheduleMode === 'exact'" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="deliver_date" class="block text-sm text-[#142238] mb-1.5">Delivery date</label>
            <x-ui.input
                id="deliver_date"
                name="deliver_date"
                type="date"
                :min="$minDate"
                :max="$maxDate"
                x-model="deliverDate"
                class="tabular-nums"
            />
        </div>

        <div>
            <label for="delivery_hour" class="block text-sm text-[#142238] mb-1.5">Arrival hour</label>
            <select
                id="delivery_hour"
                name="delivery_hour"
                x-model="deliveryHour"
                class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] tabular-nums"
            >
                @foreach ($deliveryHours as $hour)
                    <option value="{{ $hour }}">{{ $hour }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="timezone" class="block text-sm text-[#142238] mb-1.5">Time zone</label>
            <x-ui.input
                id="timezone"
                name="timezone"
                type="text"
                x-model="timezone"
            />
        </div>
    </div>

    <div x-show="scheduleMode === 'surprise'" x-cloak class="p-5 rounded-lg bg-[#FAF9F1] border border-[#D4D3C8] space-y-3">
        <label for="surprise_window" class="block text-sm text-[#142238]">Choose a surprise window</label>
        <select
            id="surprise_window"
            name="surprise_window"
            x-model="surpriseWindow"
            class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
        >
            @foreach ($surpriseWindows as $window)
                <option value="{{ $window }}">{{ $window }}</option>
            @endforeach
        </select>
        <p class="text-sm text-[#5C5C54] leading-relaxed">
            DearFuture picks one surprise day inside this window when you confirm your email, and keeps that exact date hidden even from you until arrival day.
        </p>
    </div>
</fieldset>

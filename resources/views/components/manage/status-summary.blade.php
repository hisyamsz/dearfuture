@props([
    'letter',
])

@php
    $theme = \App\Enums\PaperTheme::fromQuery($letter['paper_theme'] ?? null);
    $sealAsset = $theme === \App\Enums\PaperTheme::BotanicalSage
        ? '/assets/plates/wax-seal-olive.png'
        : '/assets/plates/wax-seal-crimson.png';

    $status = (string) ($letter['status'] ?? 'scheduled');
    $heading = match ($status) {
        'delivered' => 'Delivered',
        'failed' => 'Delivery could not be completed',
        'suppressed_opt_out' => 'Recipient opted out',
        'canceled' => 'Letter canceled',
        default => 'Scheduled delivery',
    };
    $footerNote = match ($status) {
        'delivered' => 'This letter has already been delivered. Check your inbox for the private link to open it.',
        'failed' => 'Delivery could not be completed for at least one email address. Changes to addresses are closed after arrival day.',
        'suppressed_opt_out' => 'The recipient chose not to receive letters from DearFuture, so their copy was not sent.',
        default => 'This letter is sealed. Nobody can view or edit its title, text, mood, or reflection before arrival day.',
    };
@endphp

<section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-7 space-y-5">
    <div class="flex items-center justify-between gap-4 pb-4 border-b border-[#E5E4DC]">
        <div class="flex items-center gap-3.5">
            <img src="{{ $sealAsset }}" alt="Sealed wax stamp" class="w-11 h-11 object-contain">
            <div>
                <h2 class="font-serif text-xl text-[#0B192F]">{{ $heading }}</h2>
                <p class="text-sm text-[#5E5E56] tabular-nums">
                    @if (($letter['schedule_mode'] ?? 'exact') === 'surprise')
                        Surprise window: {{ $letter['surprise_window'] }} (exact date hidden)
                    @elseif ($status === 'scheduled')
                        Arriving {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
                    @else
                        Scheduled for {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
                    @endif
                </p>
            </div>
        </div>
    </div>

    <p class="text-sm text-[#5C5C54] leading-relaxed">
        {{ $footerNote }}
    </p>

    @if ($status === 'scheduled')
        <div class="pt-1">
            <x-ui.button :href="route('manage.countdown', ['code' => $letter['code']])" variant="secondary" size="sm">
                View sealed countdown
            </x-ui.button>
        </div>
    @endif
</section>

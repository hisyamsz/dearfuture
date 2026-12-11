<?php

namespace App\Enums;

enum PaperTheme: string
{
    case ClassicIvory = 'classic-ivory';
    case MidnightInk = 'midnight-ink';
    case BotanicalSage = 'botanical-sage';
    case VintagePostcard = 'vintage-postcard';

    public static function fromQuery(?string $value): self
    {
        if ($value === null) {
            return self::ClassicIvory;
        }

        return self::tryFrom($value) ?? self::ClassicIvory;
    }

    public function label(): string
    {
        return match ($this) {
            self::ClassicIvory => 'Classic Ivory',
            self::MidnightInk => 'Midnight Ink',
            self::BotanicalSage => 'Botanical Sage',
            self::VintagePostcard => 'Vintage Postcard',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ClassicIvory => 'Cream paper with dark charcoal text and a crimson wax seal.',
            self::MidnightInk => 'Deep navy paper with pale ivory text and muted gold border lines.',
            self::BotanicalSage => 'Pale sage green paper with a botanical border and an olive wax seal.',
            self::VintagePostcard => 'Warm parchment paper with postcard borders, monospace dates, and a postmark stamp.',
        };
    }

    public function swatchBackground(): string
    {
        return match ($this) {
            self::ClassicIvory => '#F6F5E6',
            self::MidnightInk => '#243547',
            self::BotanicalSage => '#D7DCCC',
            self::VintagePostcard => '#F1E5D1',
        };
    }

    public function swatchForeground(): string
    {
        return match ($this) {
            self::ClassicIvory => '#1C2634',
            self::MidnightInk => '#F2F4F4',
            self::BotanicalSage => '#1F2D1D',
            self::VintagePostcard => '#27271D',
        };
    }

    public function swatchBorder(): string
    {
        return match ($this) {
            self::ClassicIvory => '#DDD9C8',
            self::MidnightInk => '#42586E',
            self::BotanicalSage => '#A5B29B',
            self::VintagePostcard => '#C9B89C',
        };
    }

    public function sealAsset(): string
    {
        return match ($this) {
            self::BotanicalSage => '/assets/plates/wax-seal-olive.png',
            self::VintagePostcard => '/assets/plates/postcard-stamp.png',
            self::ClassicIvory, self::MidnightInk => '/assets/plates/wax-seal-crimson.png',
        };
    }

    public function sealAlt(): string
    {
        return match ($this) {
            self::BotanicalSage => 'Olive wax seal',
            self::VintagePostcard => 'Vintage postmark stamp',
            self::ClassicIvory, self::MidnightInk => 'Crimson wax seal',
        };
    }

    /**
     * Canvas exporter palette derived from this single stationery source of truth.
     *
     * @return array<string, ?string>
     */
    public function exportPalette(): array
    {
        return match ($this) {
            self::ClassicIvory => [
                'canvasBg' => '#F4F3E7',
                'sheetBg' => $this->swatchBackground(),
                'sheetBorder' => $this->swatchBorder(),
                'innerBorder' => null,
                'ink' => $this->swatchForeground(),
                'muted' => '#5A5E66',
                'snapshotText' => '#3A414C',
                'rule' => 'rgba(28, 38, 52, 0.16)',
                'quoteRule' => 'rgba(28, 38, 52, 0.34)',
                'metaFont' => "'Actor', ui-sans-serif, system-ui, sans-serif",
                'sealSrc' => $this->sealAsset(),
                'sealKind' => 'seal',
                'framePlate' => null,
            ],
            self::MidnightInk => [
                'canvasBg' => '#192636',
                'sheetBg' => $this->swatchBackground(),
                'sheetBorder' => '#3E5369',
                'innerBorder' => 'rgba(199, 178, 123, 0.45)',
                'ink' => $this->swatchForeground(),
                'muted' => '#C7B27B',
                'snapshotText' => '#CBD4DF',
                'rule' => 'rgba(199, 178, 123, 0.30)',
                'quoteRule' => '#C7B27B',
                'metaFont' => "'Actor', ui-sans-serif, system-ui, sans-serif",
                'sealSrc' => $this->sealAsset(),
                'sealKind' => 'seal',
                'framePlate' => null,
            ],
            self::BotanicalSage => [
                'canvasBg' => '#ECEFE5',
                'sheetBg' => $this->swatchBackground(),
                'sheetBorder' => '#B0BCAA',
                'innerBorder' => null,
                'ink' => $this->swatchForeground(),
                'muted' => '#3D4E3B',
                'snapshotText' => '#2A3A28',
                'rule' => 'rgba(31, 45, 29, 0.16)',
                'quoteRule' => 'rgba(31, 45, 29, 0.36)',
                'metaFont' => "'Actor', ui-sans-serif, system-ui, sans-serif",
                'sealSrc' => $this->sealAsset(),
                'sealKind' => 'seal',
                'framePlate' => '/assets/plates/sage-botanical-frame.png',
            ],
            self::VintagePostcard => [
                'canvasBg' => '#EDE5D6',
                'sheetBg' => $this->swatchBackground(),
                'sheetBorder' => '#D4C4A8',
                'innerBorder' => 'rgba(184, 167, 139, 0.72)',
                'ink' => $this->swatchForeground(),
                'muted' => '#5D5547',
                'snapshotText' => '#3E3A30',
                'rule' => 'rgba(39, 39, 29, 0.16)',
                'quoteRule' => 'rgba(39, 39, 29, 0.36)',
                'metaFont' => "'IBM Plex Mono', ui-monospace, monospace",
                'sealSrc' => $this->sealAsset(),
                'sealKind' => 'stamp',
                'framePlate' => null,
            ],
        };
    }

    /**
     * Single source of truth for paper theme metadata passed to Blade and Alpine components.
     *
     * @return list<array{id: string, label: string, description: string, bg: string, fg: string, border: string, sealAsset: string, sealAlt: string, exportPalette: array<string, ?string>}>
     */
    public static function options(): array
    {
        return array_map(
            static fn (self $theme): array => [
                'id' => $theme->value,
                'label' => $theme->label(),
                'description' => $theme->description(),
                'bg' => $theme->swatchBackground(),
                'fg' => $theme->swatchForeground(),
                'border' => $theme->swatchBorder(),
                'sealAsset' => $theme->sealAsset(),
                'sealAlt' => $theme->sealAlt(),
                'exportPalette' => $theme->exportPalette(),
            ],
            self::cases()
        );
    }
}

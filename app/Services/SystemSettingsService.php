<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SystemSettingsService
{
    private const CACHE_KEY = 'dearfuture.system_settings';

    public function maxScheduleYears(): int
    {
        $value = (int) $this->get('max_schedule_years', (string) config('dearfuture.max_schedule_years', 10));

        return max(1, $value);
    }

    public function dailyLetterQuota(): int
    {
        $value = (int) $this->get('daily_letter_quota', (string) config('dearfuture.daily_letter_quota', 5));

        return max(1, $value);
    }

    public function isMaintenanceMode(): bool
    {
        $raw = strtolower(trim((string) $this->get('maintenance_mode', '0')));

        return in_array($raw, ['1', 'true', 'yes', 'on'], true);
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function get(string $key, string $default): string
    {
        $all = $this->allSettings();

        return $all[$key] ?? $default;
    }

    /**
     * @return array<string, string>
     */
    private function allSettings(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 60, function (): array {
                if (! Schema::hasTable('system_settings')) {
                    return [];
                }

                return SystemSetting::query()
                    ->pluck('value', 'key')
                    ->map(static fn (mixed $value): string => (string) $value)
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }
}

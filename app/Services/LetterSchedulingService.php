<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

class LetterSchedulingService
{
    public function __construct(
        private readonly SystemSettingsService $settings,
    ) {}

    /**
     * Minimum delivery is always +1 calendar day to block instant email relay abuse.
     */
    public function minimumDeliverDate(string $timezone = 'UTC'): string
    {
        return CarbonImmutable::now($timezone)->addDay()->format('Y-m-d');
    }

    public function maximumDeliverDate(string $timezone = 'UTC'): string
    {
        $maxYears = $this->settings->maxScheduleYears();

        return CarbonImmutable::now($timezone)->addYears($maxYears)->format('Y-m-d');
    }

    public function defaultDeliverDate(string $timezone = 'UTC'): string
    {
        return CarbonImmutable::now($timezone)->addYear()->format('Y-m-d');
    }

    /**
     * @return list<string>
     */
    public function deliveryHourOptions(): array
    {
        $hours = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $hours[] = sprintf('%02d:00', $hour);
        }

        return $hours;
    }

    /**
     * @return list<string>
     */
    public function surpriseWindowOptions(): array
    {
        return [
            'Between 3 and 6 months from today',
            'Between 6 and 12 months from today',
            'Between 1 and 2 years from today',
            'Between 2 and 5 years from today',
        ];
    }

    /**
     * @return list<string>
     */
    public function reflectionPrompts(): array
    {
        return [
            'What is one thing you hope you never forget about today?',
            'Who helped you out this week?',
            'What promise do you want to keep this year?',
            'Where are you sitting right now, and what can you hear?',
        ];
    }

    public function calculateDeliverAtUtc(string $deliverDate, string $deliveryHour, string $timezone): CarbonImmutable
    {
        if (! in_array($deliveryHour, $this->deliveryHourOptions(), true)) {
            throw new InvalidArgumentException('Choose a valid delivery hour.');
        }

        $localDateTime = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$deliverDate} {$deliveryHour}", $timezone);

        if ($localDateTime === false) {
            throw new InvalidArgumentException('Choose a valid delivery date and timezone.');
        }

        $todayLocal = CarbonImmutable::now($timezone)->startOfDay();
        $minLocalDate = $todayLocal->addDay();
        $maxLocalDate = $todayLocal->addYears($this->settings->maxScheduleYears());

        if ($localDateTime->startOfDay()->lessThan($minLocalDate)) {
            throw new InvalidArgumentException('Delivery date must be at least tomorrow in your chosen timezone.');
        }

        if ($localDateTime->startOfDay()->greaterThan($maxLocalDate)) {
            throw new InvalidArgumentException("Delivery date cannot be more than {$this->settings->maxScheduleYears()} years from today.");
        }

        $utc = $localDateTime->setTimezone('UTC');
        $minUtc = CarbonImmutable::now('UTC')->addHour();

        if ($utc->lessThan($minUtc)) {
            throw new InvalidArgumentException('Choose a delivery time at least one hour from now.');
        }

        return $utc;
    }

    public function sampleSurpriseDeliverAtUtc(string $windowLabel, string $deliveryHour, string $timezone): CarbonImmutable
    {
        if (! in_array($deliveryHour, $this->deliveryHourOptions(), true)) {
            $deliveryHour = '08:00';
        }

        $todayLocal = CarbonImmutable::now($timezone)->startOfDay();
        $minAllowed = $todayLocal->addDay();
        $maxAllowed = $todayLocal->addYears($this->settings->maxScheduleYears());

        [$windowStart, $windowEnd] = match ($windowLabel) {
            'Between 3 and 6 months from today' => [$todayLocal->addMonths(3), $todayLocal->addMonths(6)],
            'Between 6 and 12 months from today' => [$todayLocal->addMonths(6), $todayLocal->addMonths(12)],
            'Between 1 and 2 years from today' => [$todayLocal->addYear(), $todayLocal->addYears(2)],
            'Between 2 and 5 years from today' => [$todayLocal->addYears(2), $todayLocal->addYears(5)],
            default => throw new InvalidArgumentException('Choose a valid surprise delivery window.'),
        };

        $clampedStart = $windowStart->greaterThan($minAllowed) ? $windowStart : $minAllowed;
        $clampedEnd = $windowEnd->lessThan($maxAllowed) ? $windowEnd : $maxAllowed;

        if ($clampedEnd->lessThan($clampedStart)) {
            $clampedStart = $minAllowed;
            $clampedEnd = $maxAllowed;
        }

        $daysSpan = max(0, (int) $clampedStart->diffInDays($clampedEnd));
        $chosenDay = $clampedStart->addDays(random_int(0, $daysSpan));

        [$hour, $minute] = array_map('intval', explode(':', $deliveryHour));
        $chosenLocal = $chosenDay->setTime($hour, $minute, 0);
        $utc = $chosenLocal->setTimezone('UTC');

        $minUtc = CarbonImmutable::now('UTC')->addHour();
        if ($utc->lessThan($minUtc)) {
            return $minUtc->startOfHour()->addHour();
        }

        return $utc;
    }
}

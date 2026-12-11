<?php

namespace App\Services;

class LetterSchedulingService
{
    /**
     * Minimum delivery is always +1 calendar day to block instant email relay abuse.
     */
    public function minimumDeliverDate(): string
    {
        return now()->addDay()->format('Y-m-d');
    }

    public function maximumDeliverDate(): string
    {
        $maxYears = max(1, (int) config('dearfuture.max_schedule_years', 10));

        return now()->addYears($maxYears)->format('Y-m-d');
    }

    public function defaultDeliverDate(): string
    {
        return now()->addYear()->format('Y-m-d');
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
}

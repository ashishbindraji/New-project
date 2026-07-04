<?php

namespace App\Services\Concerns;

use Carbon\CarbonImmutable;

trait HandlesTimes
{
    protected function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

        return ($hours * 60) + $minutes;
    }

    protected function addMinutesToTime(string $time, int $duration): string
    {
        return CarbonImmutable::createFromFormat('H:i', substr($time, 0, 5))
            ->addMinutes($duration)
            ->format('H:i');
    }
}

<?php

namespace App\Repositories;

use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use Illuminate\Database\Eloquent\Collection;

class OfficeHourEventRepository
{
    public function forOfficeHour(OfficeHour $officeHour, array $filters = []): Collection
    {
        return $officeHour->events()->filter($filters)->get();
    }

    public function create(array $data): OfficeHourEvent
    {
        return OfficeHourEvent::create($data)->refresh();
    }

    public function update(OfficeHourEvent $event, array $data): OfficeHourEvent
    {
        $event->update($data);

        return $event->refresh();
    }

    public function delete(OfficeHourEvent $event): void
    {
        $event->delete();
    }
}

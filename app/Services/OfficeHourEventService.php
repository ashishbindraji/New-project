<?php

namespace App\Services;

use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Models\User;
use App\Repositories\OfficeHourEventRepository;
use App\Services\Concerns\HandlesTimes;
use Illuminate\Validation\ValidationException;

class OfficeHourEventService
{
    use HandlesTimes;

    public function __construct(private readonly OfficeHourEventRepository $events)
    {
    }

    public function create(OfficeHour $officeHour, array $data, User $user): OfficeHourEvent
    {
        $data = $this->prepare($officeHour, $data);
        $data['office_hour_id'] = $officeHour->id;
        $data['created_by'] = $user->id;

        $this->validateBusinessRules($officeHour, $data);

        $event = $this->events->create($data);
        $this->sortEvents($officeHour);

        return $event;
    }

    public function update(OfficeHourEvent $event, array $data): OfficeHourEvent
    {
        $officeHour = $event->officeHour;
        $data = $this->prepare($officeHour, $data);

        $this->validateBusinessRules($officeHour, $data, $event);

        $event = $this->events->update($event, $data);
        $this->sortEvents($officeHour);

        return $event;
    }

    public function delete(OfficeHourEvent $event): void
    {
        $officeHour = $event->officeHour;
        $this->events->delete($event);
        $this->sortEvents($officeHour);
    }

    public function reorder(OfficeHour $officeHour, array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            OfficeHourEvent::query()
                ->where('office_hour_id', $officeHour->id)
                ->whereKey($id)
                ->update(['sort_order' => $index + 1]);
        }
    }

    private function prepare(OfficeHour $officeHour, array $data): array
    {
        $data['duration'] = (int) $data['duration'];
        $data['end_time'] = $this->addMinutesToTime($data['start_time'], $data['duration']);
        $data['sort_order'] = $data['sort_order'] ?? ($officeHour->events()->max('sort_order') + 1);

        return $data;
    }

    private function validateBusinessRules(OfficeHour $officeHour, array $data, ?OfficeHourEvent $current = null): void
    {
        $start = $this->timeToMinutes($data['start_time']);
        $end = $this->timeToMinutes($data['end_time']);
        $officeStart = $this->timeToMinutes($officeHour->start_time);
        $officeEnd = $this->timeToMinutes($officeHour->end_time);

        $errors = [];

        if ($start < $officeStart || $end > $officeEnd) {
            $errors['start_time'] = 'Events must stay within the office hour time range.';
        }

        if ($data['event_type'] === OfficeHourEvent::TYPE_OFFICE_OPEN && $officeHour->events()
            ->where('event_type', OfficeHourEvent::TYPE_OFFICE_OPEN)
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->exists()) {
            $errors['event_type'] = 'Only one Office Open event is allowed.';
        }

        if ($data['event_type'] === OfficeHourEvent::TYPE_OFFICE_CLOSE && $officeHour->events()
            ->where('event_type', OfficeHourEvent::TYPE_OFFICE_CLOSE)
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->exists()) {
            $errors['event_type'] = 'Only one Office Close event is allowed.';
        }

        $overlapExists = $officeHour->events()
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($overlapExists) {
            $errors['start_time'] = 'This event overlaps another event.';
        }

        if ($data['event_type'] === OfficeHourEvent::TYPE_OFFICE_OPEN && $start !== $officeStart) {
            $errors['start_time'] = 'Office Open must begin at the office hour start time.';
        }

        if ($data['event_type'] === OfficeHourEvent::TYPE_OFFICE_CLOSE && $end !== $officeEnd) {
            $errors['duration'] = 'Office Close must end at the office hour end time.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function sortEvents(OfficeHour $officeHour): void
    {
        $events = $officeHour->events()->orderBy('start_time')->get();

        foreach ($events as $index => $event) {
            $event->updateQuietly(['sort_order' => $index + 1]);
        }
    }
}

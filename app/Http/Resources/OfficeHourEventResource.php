<?php

namespace App\Http\Resources;

use App\Models\OfficeHourEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfficeHourEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'office_hour_id' => $this->office_hour_id,
            'event_type' => $this->event_type,
            'event_type_label' => OfficeHourEvent::EVENT_TYPES[$this->event_type] ?? $this->event_type,
            'title' => $this->title,
            'description' => $this->description,
            'start_time' => substr($this->start_time, 0, 5),
            'end_time' => substr($this->end_time, 0, 5),
            'duration' => $this->duration,
            'color' => $this->color,
            'sort_order' => $this->sort_order,
            'status' => $this->status,
        ];
    }
}

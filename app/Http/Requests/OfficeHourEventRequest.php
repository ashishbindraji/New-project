<?php

namespace App\Http\Requests;

use App\Models\OfficeHourEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfficeHourEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->route('event') ? 'update office hour events' : 'create office hour events') ?? false;
    }

    public function rules(): array
    {
        return [
            'event_type' => ['required', Rule::in(array_keys(OfficeHourEvent::EVENT_TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderOfficeHourEventsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update office hour events') ?? false;
    }

    public function rules(): array
    {
        return [
            'events' => ['required', 'array'],
            'events.*' => ['integer', 'exists:office_hour_events,id'],
        ];
    }
}

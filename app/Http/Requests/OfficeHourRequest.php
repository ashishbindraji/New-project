<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfficeHourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->route('office_hour') ? 'update office hours' : 'create office hours') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}

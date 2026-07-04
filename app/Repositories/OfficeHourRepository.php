<?php

namespace App\Repositories;

use App\Models\OfficeHour;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OfficeHourRepository
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return OfficeHour::query()
            ->with(['academicYear'])
            ->withCount('events')
            ->filter($filters)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function allForSelect(): Collection
    {
        return OfficeHour::query()->with('academicYear')->orderBy('name')->get();
    }

    public function create(array $data): OfficeHour
    {
        return OfficeHour::create($data)->load('academicYear');
    }

    public function update(OfficeHour $officeHour, array $data): OfficeHour
    {
        $officeHour->update($data);

        return $officeHour->refresh()->load('academicYear');
    }

    public function delete(OfficeHour $officeHour): void
    {
        $officeHour->delete();
    }
}

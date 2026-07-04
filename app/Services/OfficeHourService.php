<?php

namespace App\Services;

use App\Models\OfficeHour;
use App\Models\User;
use App\Repositories\OfficeHourRepository;

class OfficeHourService
{
    public function __construct(private readonly OfficeHourRepository $officeHours)
    {
    }

    public function create(array $data, User $user): OfficeHour
    {
        $data['created_by'] = $user->id;

        return $this->officeHours->create($data);
    }

    public function update(OfficeHour $officeHour, array $data): OfficeHour
    {
        return $this->officeHours->update($officeHour, $data);
    }

    public function delete(OfficeHour $officeHour): void
    {
        $this->officeHours->delete($officeHour);
    }
}

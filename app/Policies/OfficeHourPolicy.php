<?php

namespace App\Policies;

use App\Models\OfficeHour;
use App\Models\User;

class OfficeHourPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('view office hours');
    }

    public function view(User $user, OfficeHour $officeHour): bool
    {
        return $user->can('view office hours');
    }

    public function create(User $user): bool
    {
        return $user->can('create office hours');
    }

    public function update(User $user, OfficeHour $officeHour): bool
    {
        return $user->can('update office hours');
    }

    public function delete(User $user, OfficeHour $officeHour): bool
    {
        return $user->can('delete office hours');
    }
}

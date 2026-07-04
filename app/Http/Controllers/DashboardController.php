<?php

namespace App\Http\Controllers;

use App\Http\Resources\OfficeHourEventResource;
use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $todaySchedule = OfficeHourEvent::query()
            ->with('officeHour.academicYear')
            ->whereHas('officeHour', fn ($query) => $query->where('status', 'active'))
            ->orderBy('start_time')
            ->limit(12)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalOfficeHours' => OfficeHour::count(),
                'activeOfficeHours' => OfficeHour::where('status', 'active')->count(),
                'totalEventSlots' => OfficeHourEvent::count(),
                'todayScheduleCount' => $todaySchedule->count(),
            ],
            'todaySchedule' => OfficeHourEventResource::collection($todaySchedule),
        ]);
    }
}

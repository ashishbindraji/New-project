<?php

namespace App\Http\Controllers;

use App\Http\Requests\OfficeHourRequest;
use App\Http\Resources\AcademicYearResource;
use App\Http\Resources\OfficeHourResource;
use App\Models\AcademicYear;
use App\Models\OfficeHour;
use App\Repositories\OfficeHourRepository;
use App\Services\OfficeHourService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Inertia\Inertia;
use Inertia\Response;

class OfficeHourController extends Controller
{
    public function __construct(
        private readonly OfficeHourRepository $officeHours,
        private readonly OfficeHourService $service,
    ) {
    }

    public function index(Request $request): Response|AnonymousResourceCollection
    {
        $this->authorize('viewAny', OfficeHour::class);

        $officeHours = $this->officeHours->paginate($request->only('academic_year_id', 'status'));

        if ($request->wantsJson()) {
            return OfficeHourResource::collection($officeHours);
        }

        return Inertia::render('OfficeHours/Index', [
            'officeHours' => OfficeHourResource::collection($officeHours),
            'academicYears' => AcademicYearResource::collection(AcademicYear::orderByDesc('is_current')->orderBy('name')->get()),
            'filters' => $request->only('academic_year_id', 'status'),
            'statuses' => ['active' => 'Active', 'inactive' => 'Inactive'],
        ]);
    }

    public function store(OfficeHourRequest $request): RedirectResponse|OfficeHourResource
    {
        $officeHour = $this->service->create($request->validated(), $request->user());

        if ($request->wantsJson()) {
            return new OfficeHourResource($officeHour);
        }

        return back()->with('success', 'Office hour created.');
    }

    public function update(OfficeHourRequest $request, OfficeHour $officeHour): RedirectResponse|OfficeHourResource
    {
        $this->authorize('update', $officeHour);

        $officeHour = $this->service->update($officeHour, $request->validated());

        if ($request->wantsJson()) {
            return new OfficeHourResource($officeHour);
        }

        return back()->with('success', 'Office hour updated.');
    }

    public function destroy(Request $request, OfficeHour $officeHour): RedirectResponse
    {
        $this->authorize('delete', $officeHour);

        $this->service->delete($officeHour);

        return back()->with('success', 'Office hour deleted.');
    }
}

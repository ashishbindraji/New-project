<?php

namespace App\Http\Controllers;

use App\Http\Requests\OfficeHourEventRequest;
use App\Http\Requests\ReorderOfficeHourEventsRequest;
use App\Http\Resources\OfficeHourEventResource;
use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Repositories\OfficeHourEventRepository;
use App\Services\OfficeHourEventService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OfficeHourEventController extends Controller
{
    public function __construct(
        private readonly OfficeHourEventRepository $events,
        private readonly OfficeHourEventService $service,
    ) {
    }

    public function index(Request $request, OfficeHour $officeHour): AnonymousResourceCollection
    {
        $this->authorize('view', $officeHour);

        return OfficeHourEventResource::collection($this->events->forOfficeHour($officeHour, $request->only('event_type', 'status')));
    }

    public function store(OfficeHourEventRequest $request, OfficeHour $officeHour): RedirectResponse|OfficeHourEventResource
    {
        $this->authorize('update', $officeHour);

        $event = $this->service->create($officeHour, $request->validated(), $request->user());

        if ($request->wantsJson()) {
            return new OfficeHourEventResource($event);
        }

        return back()->with('success', 'Event slot created.');
    }

    public function update(OfficeHourEventRequest $request, OfficeHourEvent $event): RedirectResponse|OfficeHourEventResource
    {
        $this->authorize('update', $event->officeHour);

        $event = $this->service->update($event, $request->validated());

        if ($request->wantsJson()) {
            return new OfficeHourEventResource($event);
        }

        return back()->with('success', 'Event slot updated.');
    }

    public function destroy(Request $request, OfficeHourEvent $event): RedirectResponse
    {
        $this->authorize('delete', $event->officeHour);

        $this->service->delete($event);

        return back()->with('success', 'Event slot deleted.');
    }

    public function reorder(ReorderOfficeHourEventsRequest $request, OfficeHour $officeHour): RedirectResponse
    {
        $this->authorize('update', $officeHour);

        $this->service->reorder($officeHour, $request->validated('events'));

        return back()->with('success', 'Event slots reordered.');
    }
}

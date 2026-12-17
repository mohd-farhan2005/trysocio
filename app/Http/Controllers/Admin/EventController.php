<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Event;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.events.index', [
            'events' => Event::with('branch')->latest('event_date')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event(['is_active' => true]),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['image'] = $this->uploadIfPresent($request, 'image', 'events');

        $event = Event::create($data);
        ActivityLogger::log('CREATE', 'Events', "Created event '{$event->title}'.");

        return redirect()->route('admin.events.index')->with('admin_success', 'Event created.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['image'] = $this->uploadIfPresent($request, 'image', 'events', $event->image);

        $event->update($data);
        ActivityLogger::log('UPDATE', 'Events', "Updated event '{$event->title}'.");

        return redirect()->route('admin.events.index')->with('admin_success', 'Event updated.');
    }

    public function toggleStatus(Event $event): RedirectResponse
    {
        return $this->toggleColumn($event, 'is_active', 'Events', $event->title);
    }

    public function destroy(Event $event): RedirectResponse
    {
        $title = $event->title;
        $event->delete();
        ActivityLogger::log('DELETE', 'Events', "Deleted event '{$title}'.");

        return back()->with('admin_success', 'Event deleted.');
    }

    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['nullable', 'string', 'max:80'],
            'event_date' => ['nullable', 'date'],
            'event_time' => ['nullable', 'string', 'max:60'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'location' => ['nullable', 'string', 'max:180'],
            'short_description' => ['nullable', 'string'],
            'full_description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

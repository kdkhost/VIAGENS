<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CalendarController extends Controller
{
    public function index()
    {
        return view('admin.calendar.index', [
            'sources' => CalendarSource::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function events()
    {
        return CalendarEvent::query()->with('source')->get()->map(fn (CalendarEvent $event) => [
            'id' => $event->id,
            'title' => $event->title,
            'start' => $event->starts_at?->toIso8601String(),
            'end' => $event->ends_at?->toIso8601String(),
            'allDay' => $event->all_day,
            'color' => $event->color ?: $event->source?->color,
            'extendedProps' => [
                'source' => $event->source?->name,
                'location' => $event->location,
                'metadata' => $event->metadata,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'calendar_source_id' => ['required', Rule::exists('calendar_sources', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date'],
            'all_day' => ['nullable', 'boolean'],
            'location' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $event = CalendarEvent::query()->create($data);

        return ApiResponder::success('Evento cadastrado com sucesso.', ['event' => $event], 201);
    }

    public function update(Request $request, CalendarEvent $event)
    {
        $event->update($request->validate([
            'calendar_source_id' => ['sometimes', Rule::exists('calendar_sources', 'id')],
            'title' => ['sometimes', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'date'],
            'ends_at' => ['nullable', 'date'],
            'all_day' => ['nullable', 'boolean'],
            'location' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:20'],
        ]));

        return ApiResponder::success('Evento atualizado com sucesso.', ['event' => $event->fresh()]);
    }

    public function destroy(CalendarEvent $event)
    {
        $event->delete();

        return ApiResponder::success('Evento excluido com sucesso.');
    }
}

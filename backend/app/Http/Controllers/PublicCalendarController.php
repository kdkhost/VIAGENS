<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use App\Services\ApiResponder;
use Illuminate\Http\Request;

class PublicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $events = CalendarEvent::query()
            ->with('source')
            ->where('starts_at', '>=', now()->startOfDay())
            ->when($request->string('source')->isNotEmpty(), function ($query) use ($request) {
                $query->whereHas('source', fn ($source) => $source->where('slug', $request->string('source')));
            })
            ->orderBy('starts_at')
            ->limit(80)
            ->get()
            ->map(fn (CalendarEvent $event) => [
                'id' => $event->id,
                'title' => $event->title,
                'starts_at' => $event->starts_at?->toIso8601String(),
                'ends_at' => $event->ends_at?->toIso8601String(),
                'all_day' => $event->all_day,
                'location' => $event->location,
                'source' => $event->source?->name,
                'source_slug' => $event->source?->slug,
                'color' => $event->color ?: $event->source?->color,
            ]);

        return ApiResponder::success('Agenda publica carregada.', ['events' => $events->values()]);
    }
}

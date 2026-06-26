@extends('layouts.admin')

@section('title', 'FullCalendar 6')

@section('content')
<x-admin.card title="Calendarios operacionais" icon="bi-calendar3">
    <x-slot:tools>
        <div class="d-flex flex-wrap gap-2">
            @foreach($sources as $source)
                <span class="badge" style="background: {{ $source->color }}">{{ $source->name }}</span>
            @endforeach
        </div>
    </x-slot:tools>
    <div id="calendar" class="calendar-shell" data-events="{{ route('admin.calendar.events', [], false) }}" data-store="{{ route('admin.calendar.store', [], false) }}" data-update-base="/admin/calendario/eventos"></div>
</x-admin.card>
<template id="calendar-event-template">
    <form id="swal-event-form" class="text-start">
        <label class="form-label">Calendario</label>
        <select class="form-select mb-3" name="calendar_source_id" required>
            @foreach($sources as $source)
                <option value="{{ $source->id }}">{{ $source->name }}</option>
            @endforeach
        </select>
        <label class="form-label">Titulo</label>
        <input class="form-control mb-3" name="title" required>
        <label class="form-label">Inicio</label>
        <input class="form-control mb-3" name="starts_at" value="__DATE__ 09:00" required>
        <label class="form-label">Fim</label>
        <input class="form-control mb-3" name="ends_at" value="__DATE__ 18:00">
        <label class="form-label">Local</label>
        <input class="form-control" name="location">
    </form>
</template>
@endsection

@extends('layouts.admin')

@section('title', 'Editar '.$module->name)

@section('content')
<x-admin.card title="Editar registro" icon="bi-pencil-square">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $record->code }}</span>
    </x-slot:tools>

    @include('admin.modules._form', ['module' => $module, 'record' => $record])
</x-admin.card>
@endsection

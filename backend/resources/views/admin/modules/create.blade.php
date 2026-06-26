@extends('layouts.admin')

@section('title', 'Cadastrar '.$module->name)

@section('content')
<x-admin.card title="Cadastrar registro" icon="bi-plus-square">
    <x-slot:tools>
        <span class="badge text-bg-light">{{ $module->name }}</span>
    </x-slot:tools>

    @include('admin.modules._form', ['module' => $module])
</x-admin.card>
@endsection

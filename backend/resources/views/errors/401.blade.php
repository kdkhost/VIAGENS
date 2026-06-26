@extends('layouts.auth')
@section('content')<div class="min-vh-100 d-flex align-items-center justify-content-center"><div class="premium-card p-5 text-center"><h1>401</h1><p>Acesso nao autenticado.</p><a class="btn btn-primary" href="{{ route('login') }}">Entrar</a></div></div>@endsection

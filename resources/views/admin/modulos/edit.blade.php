
@extends('layouts.app')

@section('title', 'Editar Módulo')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Editar módulo</h2>
    <p class="text-muted mb-4">{{ $modulo->nome }}</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.modulos.update', $modulo) }}"
                  method="POST">
                @csrf
                @method('PUT')

                @include('admin.modulos._form')

            </form>

        </div>
    </div>

</div>
@endsection



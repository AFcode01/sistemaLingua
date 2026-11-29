
@extends('layouts.app')

@section('title', 'Editar Curso')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Editar curso</h2>
    <p class="text-muted mb-4">Atualiza as informações de {{ $curso->titulo }}.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.cursos.update', $curso) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.cursos._form')

            </form>

        </div>
    </div>

</div>
@endsection

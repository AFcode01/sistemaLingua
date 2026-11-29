


@extends('layouts.app')

@section('title', 'Novo Curso')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Cadastrar curso</h2>
    <p class="text-muted mb-4">Define o idioma ensinado e o idioma base.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.cursos.store') }}" method="POST">
                @csrf

                @include('admin.cursos._form')

            </form>

        </div>
    </div>

</div>
@endsection


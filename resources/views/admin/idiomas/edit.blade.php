
@extends('layouts.app')

@section('title', 'Editar Idioma')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Editar idioma</h2>
        <p class="text-muted">Atualiza as informações de {{ $idioma->nome }}.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.idiomas.update', $idioma) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.idiomas._form')

            </form>

        </div>
    </div>

</div>
@endsection

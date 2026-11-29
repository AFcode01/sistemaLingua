
@extends('layouts.app')

@section('title', 'Cadastrar Idioma')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Cadastrar novo idioma</h2>
        <p class="text-muted">Preenche os dados para adicionar um idioma à plataforma.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.idiomas.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @include('admin.idiomas._form')

            </form>

        </div>
    </div>

</div>
@endsection


@extends('layouts.app')

@section('title', 'Novo Módulo')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Cadastrar módulo</h2>
    <p class="text-muted mb-4">Escolhe o curso ao qual este módulo pertence.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.modulos.store') }}" method="POST">
                @csrf

                @include('admin.modulos._form')

            </form>

        </div>
    </div>

</div>
@endsection




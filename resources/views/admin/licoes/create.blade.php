
@extends('layouts.app')

@section('title', 'Nova Lição')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Cadastrar lição</h2>
    <p class="text-muted mb-4">Adiciona uma nova lição a um módulo.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.licoes.store') }}" method="POST">
                @csrf

                @include('admin.licoes._form')

            </form>

        </div>
    </div>

</div>
@endsection


@extends('layouts.app')

@section('title', 'Editar Lição')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-1">Editar lição</h2>
    <p class="text-muted mb-4">{{ $licao->titulo }}</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.licoes.update', $licao) }}"
                  method="POST">
                @csrf
                @method('PUT')

                @include('admin.licoes._form')

            </form>

        </div>
    </div>

</div>
@endsection

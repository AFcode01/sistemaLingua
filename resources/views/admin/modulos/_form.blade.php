
@php
    $modulo = $modulo ?? null;
@endphp

<div class="row g-3">

    <div class="col-12">
        <label class="form-label">Curso *</label>

        <select name="curso_id"
                class="form-select @error('curso_id') is-invalid @enderror"
                required>
            <option value="">Seleciona o curso</option>

            @foreach($cursos as $curso)
                <option value="{{ $curso->id }}"
                    {{ (string) old('curso_id', $modulo?->curso_id) === (string) $curso->id ? 'selected' : '' }}>
                    {{ $curso->titulo }}
                </option>
            @endforeach
        </select>

        @error('curso_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Nome do módulo *</label>

        <input type="text"
               name="nome"
               class="form-control @error('nome') is-invalid @enderror"
               value="{{ old('nome', $modulo?->nome) }}"
               placeholder="Ex.: Alfabeto"
               required>

        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Ordem *</label>

        <input type="number"
               name="ordem"
               min="1"
               class="form-control @error('ordem') is-invalid @enderror"
               value="{{ old('ordem', $modulo?->ordem ?? 1) }}"
               required>

        @error('ordem')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Ícone</label>

        <input type="text"
               name="icone"
               class="form-control"
               value="{{ old('icone', $modulo?->icone) }}"
               placeholder="Ex.: bi bi-alphabet">

        <small class="text-muted">
            Podes utilizar uma classe de ícone do Bootstrap Icons.
        </small>
    </div>

    <div class="col-12">
        <label class="form-label">Descrição</label>

        <textarea name="descricao"
                  rows="4"
                  class="form-control"
                  placeholder="Descreve o que será ensinado neste módulo...">{{ old('descricao', $modulo?->descricao) }}</textarea>
    </div>

    <div class="col-12">
        <input type="hidden" name="ativo" value="0">

        <div class="form-check form-switch">
            <input type="checkbox"
                   name="ativo"
                   value="1"
                   class="form-check-input"
                   id="moduloAtivo"
                   {{ old('ativo', $modulo?->ativo ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="moduloAtivo">
                Módulo ativo
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle me-1"></i>
        {{ $modulo ? 'Guardar alterações' : 'Cadastrar módulo' }}
    </button>

    <a href="{{ route('admin.modulos.index') }}"
       class="btn btn-outline-secondary">Cancelar</a>
</div>

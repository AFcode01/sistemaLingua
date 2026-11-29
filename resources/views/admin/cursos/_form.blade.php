
@php
    $curso = $curso ?? null;
@endphp

<div class="row g-3">

    <div class="col-12">
        <label class="form-label">Título do curso *</label>

        <input type="text"
               name="titulo"
               class="form-control @error('titulo') is-invalid @enderror"
               value="{{ old('titulo', $curso?->titulo) }}"
               placeholder="Ex.: Aprender Umbundu"
               required>

        @error('titulo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Idioma que será ensinado *</label>

        <select name="idioma_id"
                class="form-select @error('idioma_id') is-invalid @enderror"
                required>
            <option value="">Seleciona o idioma</option>

            @foreach($idiomas as $idioma)
                <option value="{{ $idioma->id }}"
                    {{ (string) old('idioma_id', $curso?->idioma_id) === (string) $idioma->id ? 'selected' : '' }}>
                    {{ $idioma->nome }}
                </option>
            @endforeach
        </select>

        @error('idioma_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Idioma base das explicações *</label>

        <select name="idioma_base_id"
                class="form-select @error('idioma_base_id') is-invalid @enderror"
                required>
            <option value="">Seleciona o idioma base</option>

            @foreach($idiomas as $idioma)
                <option value="{{ $idioma->id }}"
                    {{ (string) old('idioma_base_id', $curso?->idioma_base_id) === (string) $idioma->id ? 'selected' : '' }}>
                    {{ $idioma->nome }}
                </option>
            @endforeach
        </select>

        @error('idioma_base_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">
            Exemplo: aprender Umbundu utilizando o Português nas explicações.
        </small>
    </div>

    <div class="col-12">
        <label class="form-label">Descrição</label>

        <textarea name="descricao"
                  rows="4"
                  class="form-control @error('descricao') is-invalid @enderror"
                  placeholder="Descreve o que o aluno vai aprender...">{{ old('descricao', $curso?->descricao) }}</textarea>

        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <input type="hidden" name="ativo" value="0">

        <div class="form-check form-switch">
            <input type="checkbox"
                   name="ativo"
                   value="1"
                   class="form-check-input"
                   id="cursoAtivo"
                   {{ old('ativo', $curso?->ativo ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="cursoAtivo">
                Curso ativo
            </label>
        </div>
    </div>

</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle me-1"></i>
        {{ $curso ? 'Guardar alterações' : 'Cadastrar curso' }}
    </button>

    <a href="{{ route('admin.cursos.index') }}" class="btn btn-outline-secondary">
        Cancelar
    </a>
</div>

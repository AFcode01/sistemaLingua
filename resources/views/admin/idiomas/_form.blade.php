
@php
    $idioma = $idioma ?? null;
@endphp

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Nome do idioma *</label>

        <input type="text"
               name="nome"
               class="form-control @error('nome') is-invalid @enderror"
               value="{{ old('nome', $idioma?->nome) }}"
               placeholder="Ex.: Umbundu"
               required>

        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Código do idioma *</label>

        <input type="text"
               name="codigo"
               class="form-control @error('codigo') is-invalid @enderror"
               value="{{ old('codigo', $idioma?->codigo) }}"
               placeholder="Ex.: umb"
               required>

        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">Utiliza um código curto e único para cada idioma.</small>
    </div>

    <div class="col-12">
        <label class="form-label">Descrição</label>

        <textarea name="descricao"
                  rows="4"
                  class="form-control @error('descricao') is-invalid @enderror"
                  placeholder="Escreve uma breve descrição do idioma...">{{ old('descricao', $idioma?->descricao) }}</textarea>

        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Imagem do idioma</label>

        <input type="file"
               name="imagem"
               class="form-control @error('imagem') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        @error('imagem')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">Formatos: JPG, PNG ou WEBP. Máximo: 2 MB.</small>

        @if($idioma?->imagem)
            <div class="mt-3">
                <p class="small text-muted mb-1">Imagem atual:</p>
                <img src="{{ asset('storage/' . $idioma->imagem) }}"
                     alt="{{ $idioma->nome }}"
                     width="120"
                     class="rounded">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label d-block">Estado</label>

        <input type="hidden" name="ativo" value="0">

        <div class="form-check form-switch mt-2">
            <input type="checkbox"
                   name="ativo"
                   value="1"
                   class="form-check-input"
                   id="ativo"
                   {{ old('ativo', $idioma?->ativo ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="ativo">
                Idioma ativo
            </label>
        </div>
    </div>

</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle me-1"></i>
        {{ $idioma ? 'Guardar alterações' : 'Cadastrar idioma' }}
    </button>

    <a href="{{ route('admin.idiomas.index') }}" class="btn btn-outline-secondary">
        Cancelar
    </a>
</div>


@php
    $licao = $licao ?? null;
@endphp

<div class="row g-3">

    <div class="col-12">
        <label class="form-label">Módulo *</label>

        <select name="modulo_id"
                class="form-select @error('modulo_id') is-invalid @enderror"
                required>
            <option value="">Seleciona o módulo</option>

            @foreach($modulos as $modulo)
                <option value="{{ $modulo->id }}"
                    {{ (string) old('modulo_id', $licao?->modulo_id) === (string) $modulo->id ? 'selected' : '' }}>
                    {{ $modulo->curso->titulo }} — {{ $modulo->nome }}
                </option>
            @endforeach
        </select>

        @error('modulo_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Título da lição *</label>

        <input type="text"
               name="titulo"
               class="form-control @error('titulo') is-invalid @enderror"
               value="{{ old('titulo', $licao?->titulo) }}"
               placeholder="Ex.: Conhecendo as letras"
               required>

        @error('titulo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Ordem *</label>

        <input type="number"
               name="ordem"
               min="1"
               class="form-control"
               value="{{ old('ordem', $licao?->ordem ?? 1) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Recompensa XP *</label>

        <input type="number"
               name="xp_recompensa"
               min="0"
               class="form-control"
               value="{{ old('xp_recompensa', $licao?->xp_recompensa ?? 10) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Pontuação mínima (%) *</label>

        <input type="number"
               name="pontuacao_minima"
               min="0"
               max="100"
               class="form-control"
               value="{{ old('pontuacao_minima', $licao?->pontuacao_minima ?? 70) }}"
               required>
    </div>

    <div class="col-12">
        <label class="form-label">Descrição</label>

        <textarea name="descricao"
                  rows="4"
                  class="form-control"
                  placeholder="Descreve o objetivo desta lição...">{{ old('descricao', $licao?->descricao) }}</textarea>
    </div>

    <div class="col-12">
        <input type="hidden" name="ativo" value="0">

        <div class="form-check form-switch">
            <input type="checkbox"
                   name="ativo"
                   value="1"
                   class="form-check-input"
                   id="licaoAtiva"
                   {{ old('ativo', $licao?->ativo ?? true) ? 'checked' : '' }}>

            <label class="form-check-label" for="licaoAtiva">
                Lição ativa
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle me-1"></i>
        {{ $licao ? 'Guardar alterações' : 'Cadastrar lição' }}
    </button>

    <a href="{{ route('admin.licoes.index') }}"
       class="btn btn-outline-secondary">Cancelar</a>
</div>

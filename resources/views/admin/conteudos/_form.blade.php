
@php
    $editando = isset($conteudo);
@endphp

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Idioma <span class="text-danger">*</span></label>

        <select name="idioma_id"
                class="form-select @error('idioma_id') is-invalid @enderror"
                required>

            <option value="">Selecionar idioma</option>

            @foreach($idiomas as $idioma)
                <option value="{{ $idioma->id }}"
                    @selected(old('idioma_id', $conteudo->idioma_id ?? '') == $idioma->id)>
                    {{ $idioma->nome }}
                </option>
            @endforeach

        </select>

        @error('idioma_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Tipo de conteúdo <span class="text-danger">*</span></label>

        <select name="tipo"
                class="form-select @error('tipo') is-invalid @enderror"
                required>

            <option value="">Selecionar tipo</option>

            <option value="letra" @selected(old('tipo', $conteudo->tipo ?? '') == 'letra')>Letra</option>
            <option value="palavra" @selected(old('tipo', $conteudo->tipo ?? '') == 'palavra')>Palavra</option>
            <option value="numero" @selected(old('tipo', $conteudo->tipo ?? '') == 'numero')>Número</option>
            <option value="frase" @selected(old('tipo', $conteudo->tipo ?? '') == 'frase')>Frase</option>
            <option value="expressao" @selected(old('tipo', $conteudo->tipo ?? '') == 'expressao')>Expressão</option>

        </select>

        @error('tipo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Texto em Umbundu <span class="text-danger">*</span></label>

        <input type="text"
               name="texto"
               class="form-control @error('texto') is-invalid @enderror"
               value="{{ old('texto', $conteudo->texto ?? '') }}"
               placeholder="Ex.: Wakolapo"
               required>

        @error('texto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Transcrição fonética</label>

        <input type="text"
               name="transcricao_fonetica"
               class="form-control @error('transcricao_fonetica') is-invalid @enderror"
               value="{{ old('transcricao_fonetica', $conteudo->transcricao_fonetica ?? '') }}"
               placeholder="Ex.: wa.ko.la.po">

        @error('transcricao_fonetica')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Imagem</label>

        <input type="file"
               name="imagem"
               class="form-control @error('imagem') is-invalid @enderror"
               accept="image/jpeg,image/png,image/webp">

        @error('imagem')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if($editando && $conteudo->imagem)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$conteudo->imagem) }}"
                     alt="Imagem atual"
                     width="100"
                     class="rounded border">
                <div class="small text-muted">Imagem atual</div>
            </div>
        @endif
    </div>

    <div class="col-12">
        <label class="form-label">Explicação</label>

        <textarea name="explicacao"
                  rows="4"
                  class="form-control @error('explicacao') is-invalid @enderror"
                  placeholder="Explica o significado ou a utilização deste conteúdo...">{{ old('explicacao', $conteudo->explicacao ?? '') }}</textarea>

        @error('explicacao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox"
                   name="ativo"
                   value="1"
                   class="form-check-input"
                   id="ativo"
                   @checked(old('ativo', $conteudo->ativo ?? true))>

            <label class="form-check-label" for="ativo">
                Conteúdo ativo
            </label>
        </div>
    </div>

</div>

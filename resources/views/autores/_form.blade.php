{{-- 
    Partial de Formulário para Autores
    Utilizado de forma compartilhada pelas views de Cadastro (create) e Edição (edit).
    Garante a persistência dos dados digitados através do helper old() e exibe mensagens de erro.
--}}

@csrf

{{-- Campo: Nome do Autor --}}
<div class="mb-3">
    <label for="AUTNOME" class="form-label">Nome do Autor *</label>
    <input type="text" class="form-control @error('AUTNOME') is-invalid @enderror" id="AUTNOME" name="AUTNOME" value="{{ old('AUTNOME', $autor->AUTNOME ?? '') }}" required>
    @error('AUTNOME')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo: Pseudônimo --}}
<div class="mb-3">
    <label for="AUTPSEUDONIMO" class="form-label">Pseudônimo</label>
    <input type="text" class="form-control @error('AUTPSEUDONIMO') is-invalid @enderror" id="AUTPSEUDONIMO" name="AUTPSEUDONIMO" value="{{ old('AUTPSEUDONIMO', $autor->AUTPSEUDONIMO ?? '') }}">
    @error('AUTPSEUDONIMO')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo: Biografia (Textarea) --}}
<div class="mb-3">
    <label for="AUTBIOGRAFIA" class="form-label">Biografia</label>
    <textarea class="form-control @error('AUTBIOGRAFIA') is-invalid @enderror" id="AUTBIOGRAFIA" name="AUTBIOGRAFIA" rows="4">{{ old('AUTBIOGRAFIA', $autor->AUTBIOGRAFIA ?? '') }}</textarea>
    @error('AUTBIOGRAFIA')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo: País de Nascimento --}}
<div class="mb-3">
    <label for="AUTPAISNASC" class="form-label">País de Nascimento</label>
    <input type="text" class="form-control @error('AUTPAISNASC') is-invalid @enderror" id="AUTPAISNASC" name="AUTPAISNASC" value="{{ old('AUTPAISNASC', $autor->AUTPAISNASC ?? '') }}">
    @error('AUTPAISNASC')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

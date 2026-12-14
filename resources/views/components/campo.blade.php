@props([
    'name',
    'id' => null,
    'label' => null,
    'ajuda' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    $ajudaId = $ajuda ? "{$inputId}-ajuda" : null;
    $erroId = $errors->has($name) ? "{$inputId}-erro" : null;
    $describedBy = collect([$ajudaId, $erroId])->filter()->implode(' ');
@endphp

<div>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-800">
            {{ $label }}
            @if ($required)
                <span class="text-red-700 font-bold" aria-hidden="true">*</span>
                <span class="sr-only">(obrigatório)</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required aria-required="true" @endif
        @if ($errors->has($name)) aria-invalid="true" @endif
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge([
            'class' => 'mt-1 block w-full rounded border-gray-400 text-gray-900 shadow-sm focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700 focus:outline-none ' . ($errors->has($name) ? 'border-red-600 focus:border-red-700 focus:ring-red-700' : '')
        ]) }}
    >

    @if ($ajuda)
        <p id="{{ $ajudaId }}" class="mt-1 text-xs text-gray-700">{{ $ajuda }}</p>
    @endif

    @error($name)
        <p id="{{ $erroId }}" role="alert" class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>

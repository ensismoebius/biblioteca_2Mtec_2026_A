@props(['variante' => 'primario'])

@php
    $classes = match ($variante) {
        'secundario' => 'bg-gray-200 text-gray-900 hover:bg-gray-300 focus-visible:ring-gray-700',
        'perigo' => 'bg-red-700 text-white hover:bg-red-800 focus-visible:ring-red-700',
        default => 'bg-indigo-700 text-white hover:bg-indigo-800 focus-visible:ring-indigo-700',
    };
@endphp

<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'px-4 py-2 rounded font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 '.$classes
]) }}>
    {{ $slot }}
</button>

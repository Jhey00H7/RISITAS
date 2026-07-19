{{--
  Componente de badge/etiqueta reutilizable
  
  @param string $variant - Tipo: 'primary', 'secondary', 'success', 'warning', 'danger', 'info'
  @param string $size - Tamaño: 'sm', 'md', 'lg'
--}}

@props([
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variantClasses = [
        'primary' => 'bg-orange-100 text-orange-800',
        'secondary' => 'bg-gray-100 text-gray-800',
        'success' => 'bg-green-100 text-green-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-blue-100 text-blue-800',
    ];
    
    $sizeClasses = [
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-3 py-1 text-sm',
        'lg' => 'px-4 py-2 text-base',
    ];
    
    $classes = 'inline-flex items-center gap-1 font-semibold rounded-full ' . 
               ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' .
               ($sizeClasses[$size] ?? $sizeClasses['md']);
@endphp

<span class="{{ $classes }}">
    {{ $slot }}
</span>

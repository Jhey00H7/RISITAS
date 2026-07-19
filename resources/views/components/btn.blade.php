{{--
  Componente de botón reutilizable
  
  @param string $variant - Tipo: 'primary', 'secondary', 'outline', 'danger', 'success', 'ghost'
  @param string $size - Tamaño: 'xs', 'sm', 'md', 'lg', 'xl'
  @param string $href - URL si es enlace (opcional)
  @param boolean $disabled - Si está deshabilitado
  @param string $icon - Clase de Font Awesome (opcional)
  @param string $class - Clases adicionales
--}}

@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'disabled' => false,
    'icon' => null,
    'class' => '',
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold rounded-lg transition duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2';
    
    $variantClasses = [
        'primary' => 'bg-orange-500 hover:bg-orange-600 text-white focus:ring-orange-500',
        'secondary' => 'bg-gray-200 hover:bg-gray-300 text-gray-800 focus:ring-gray-400',
        'outline' => 'border-2 border-orange-500 text-orange-500 hover:bg-orange-50 focus:ring-orange-500',
        'danger' => 'bg-red-500 hover:bg-red-600 text-white focus:ring-red-500',
        'success' => 'bg-green-500 hover:bg-green-600 text-white focus:ring-green-500',
        'ghost' => 'text-gray-700 hover:bg-gray-100 focus:ring-gray-300',
    ];
    
    $sizeClasses = [
        'xs' => 'px-2 py-1 text-xs',
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-base',
        'lg' => 'px-6 py-3 text-lg',
        'xl' => 'px-8 py-4 text-xl',
    ];
    
    $finalClasses = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md']);
    
    if ($disabled) {
        $finalClasses .= ' opacity-50 cursor-not-allowed';
    }
    
    if ($class) {
        $finalClasses .= ' ' . $class;
    }
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $finalClasses }}" @if($disabled) onclick="return false;" @endif>
        @if($icon)
            <i class="fas {{ $icon }}"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $finalClasses }}" @if($disabled) disabled @endif>
        @if($icon)
            <i class="fas {{ $icon }}"></i>
        @endif
        {{ $slot }}
    </button>
@endif

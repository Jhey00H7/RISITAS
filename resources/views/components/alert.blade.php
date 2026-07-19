{{--
  Componente de alerta reutilizable
  
  @param string $type - Tipo: 'success', 'error', 'warning', 'info'
  @param string $title - Título de la alerta
  @param boolean $dismissible - Puede cerrarse
--}}

@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
    $typeClasses = [
        'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'text' => 'text-green-800', 'icon' => 'fa-check-circle text-green-600'],
        'error' => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'text' => 'text-red-800', 'icon' => 'fa-exclamation-circle text-red-600'],
        'warning' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'text' => 'text-yellow-800', 'icon' => 'fa-exclamation-triangle text-yellow-600'],
        'info' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-800', 'icon' => 'fa-info-circle text-blue-600'],
    ];
    
    $config = $typeClasses[$type] ?? $typeClasses['info'];
@endphp

<div class="rounded-lg border {{ $config['border'] }} {{ $config['bg'] }} p-4 flex items-start gap-3 alert-{{ $type }}" role="alert">
    <i class="fas {{ $config['icon'] }} mt-0.5 flex-shrink-0"></i>
    
    <div class="flex-1">
        @if($title)
            <h4 class="font-bold {{ $config['text'] }}">{{ $title }}</h4>
        @endif
        <div class="{{ $config['text'] }} text-sm mt-1">
            {{ $slot }}
        </div>
    </div>
    
    @if($dismissible)
        <button type="button" class="text-gray-400 hover:text-gray-600 flex-shrink-0" onclick="this.closest('.alert-{{ $type }}').remove()">
            <i class="fas fa-times"></i>
        </button>
    @endif
</div>

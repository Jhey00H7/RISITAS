{{--
  Componente de tarjeta reutilizable
  
  @param string $title - Título de la tarjeta
  @param string $subtitle - Subtítulo (opcional)
  @param boolean $padding - Aplicar padding
  @param string $class - Clases adicionales
--}}

@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
    'class' => '',
])

<div class="rounded-lg border border-gray-100 bg-white shadow-sm hover:shadow-md transition duration-300 {{ $class }}">
    @if($title || $subtitle)
        <div class="border-b border-gray-100 {{ $padding ? 'px-6 py-4' : 'p-0' }}">
            @if($title)
                <h3 class="text-lg font-bold text-gray-800">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="text-sm text-gray-600 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    
    <div class="{{ $padding ? 'p-6' : 'p-0' }}">
        {{ $slot }}
    </div>
</div>

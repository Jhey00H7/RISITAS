{{--
  Componente de tarjeta de producto
  
  @param Product $product - Modelo del producto
  @param boolean $showRating - Mostrar calificación
  @param boolean $showAuthor - Mostrar autor
--}}

@props([
    'product',
    'showRating' => true,
    'showAuthor' => true,
])

<div class="group overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
    <!-- Imagen del Producto -->
    <div class="relative h-64 overflow-hidden bg-gray-200">
        <img src="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" 
             alt="{{ $product->title }}" 
             class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
        
        <!-- Badge de Descuento -->
        @if($product->discount_percent > 0)
            <div class="absolute right-3 top-3 rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">
                -{{ $product->discount_percent }}%
            </div>
        @endif
        
        <!-- Badge de Stock -->
        <div class="absolute left-3 top-3 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }} px-3 py-1 text-xs font-semibold text-white">
            {{ $product->stock > 0 ? 'En stock' : 'Sin stock' }}
        </div>
    </div>
    
    <!-- Contenido -->
    <div class="space-y-3 p-4">
        <h3 class="line-clamp-2 font-bold text-gray-800 group-hover:text-orange-500 transition">
            {{ $product->title }}
        </h3>
        
        @if($showAuthor)
            <p class="text-sm text-gray-600">{{ $product->author ?? $product->publisher ?? 'RISITAS' }}</p>
        @endif
        
        <!-- Rating -->
        @if($showRating)
            <div class="flex items-center gap-1">
                @for($i = 0; $i < 5; $i++)
                    <i class="fas fa-star {{ $i < floor($product->rating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                @endfor
                <span class="text-xs text-gray-600">({{ $product->views ?? 0 }} vistas)</span>
            </div>
        @endif
        
        <!-- Precio -->
        <div class="flex items-center gap-2">
            <span class="text-xl font-bold text-orange-500">S/ {{ number_format($product->price, 2) }}</span>
            @if($product->discount_percent > 0)
                <span class="text-sm text-gray-500 line-through">
                    S/ {{ number_format($product->price / (1 - ($product->discount_percent / 100)), 2) }}
                </span>
            @endif
        </div>
        
        <!-- Botones de Acción -->
        <div class="flex gap-2 pt-2">
            <x-btn href="/productos/{{ $product->id }}" 
                   variant="outline" 
                   size="sm" 
                   class="flex-1 text-center"
                   icon="fa-eye">
                Ver
            </x-btn>
            <button type="button" 
                    data-add-to-cart 
                    data-product-id="{{ $product->id }}" 
                    data-price="{{ $product->price }}" 
                    data-title="{{ $product->title }}"
                    data-image="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}"
                    class="flex-1 btn-cart-premium text-sm">
                <i class="fas fa-shopping-cart"></i>
                <span data-cart-label>Agregar</span>
            </button>
        </div>
    </div>
</div>

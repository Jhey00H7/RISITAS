@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $producto->title }}</h1>
            <p class="text-gray-600 mt-2">SKU: {{ $producto->isbn ?? 'N/A' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.productos.edit', $producto) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-medium transition">
                ✏️ Editar
            </a>
            <a href="{{ route('admin.productos.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition">
                ← Volver
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Image -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Imagen del Producto</h2>
                <div class="rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center" style="min-height: 400px;">
                    @if($producto->image)
                        <img src="{{ asset('storage/' . $producto->image) }}" alt="{{ $producto->title }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Descripción</h2>
                @if($producto->description)
                    <p class="text-gray-700 mb-4">{{ $producto->description }}</p>
                @endif
                @if($producto->long_description)
                    <div class="prose prose-sm max-w-none text-gray-700">
                        {{ $producto->long_description }}
                    </div>
                @endif
                @if(!$producto->description && !$producto->long_description)
                    <p class="text-gray-500 italic">Sin descripción</p>
                @endif
            </div>

            <!-- Book Information -->
            @if($producto->author || $producto->isbn || $producto->publisher || $producto->publication_year || $producto->pages)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Información del Libro</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($producto->author)
                            <div>
                                <p class="text-sm font-medium text-gray-600">Autor</p>
                                <p class="text-lg text-gray-900">{{ $producto->author }}</p>
                            </div>
                        @endif
                        @if($producto->isbn)
                            <div>
                                <p class="text-sm font-medium text-gray-600">ISBN</p>
                                <p class="text-lg text-gray-900 font-mono">{{ $producto->isbn }}</p>
                            </div>
                        @endif
                        @if($producto->publisher)
                            <div>
                                <p class="text-sm font-medium text-gray-600">Editorial</p>
                                <p class="text-lg text-gray-900">{{ $producto->publisher }}</p>
                            </div>
                        @endif
                        @if($producto->publication_year)
                            <div>
                                <p class="text-sm font-medium text-gray-600">Año de Publicación</p>
                                <p class="text-lg text-gray-900">{{ $producto->publication_year }}</p>
                            </div>
                        @endif
                        @if($producto->pages)
                            <div>
                                <p class="text-sm font-medium text-gray-600">Páginas</p>
                                <p class="text-lg text-gray-900">{{ $producto->pages }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Pricing -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Precios</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center pb-3 border-b">
                        <span class="text-gray-600">Precio de Venta:</span>
                        <span class="text-2xl font-bold text-green-600">${{ number_format($producto->price, 2) }}</span>
                    </div>
                    @if($producto->cost)
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Costo:</span>
                            <span class="text-lg text-gray-700">${{ number_format($producto->cost, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Margen:</span>
                            <span class="text-lg font-semibold text-blue-600">
                                @php
                                    $margin = (($producto->price - $producto->cost) / $producto->price) * 100;
                                @endphp
                                {{ number_format($margin, 1) }}%
                            </span>
                        </div>
                    @endif
                    @if($producto->discount_percent > 0)
                        <div class="mt-3 pt-3 border-t">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Descuento:</span>
                                <span class="text-lg font-semibold text-red-600">{{ $producto->discount_percent }}%</span>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-gray-600">Precio con Descuento:</span>
                                <span class="text-lg font-bold text-orange-600">
                                    ${{ number_format($producto->price * (1 - $producto->discount_percent / 100), 2) }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stock -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Inventario</h2>
                <div class="text-center py-4">
                    <p class="text-5xl font-bold {{ $producto->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $producto->stock }}
                    </p>
                    <p class="text-gray-600 mt-2">unidades disponibles</p>
                </div>
                @if($producto->stock === 0)
                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded">
                        <p class="text-sm text-red-800">⚠️ Producto sin stock</p>
                    </div>
                @elseif($producto->stock < 5)
                    <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded">
                        <p class="text-sm text-yellow-800">⚠️ Stock bajo</p>
                    </div>
                @endif
            </div>

            <!-- Category -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Categoría</h2>
                @if($producto->category)
                    <div class="inline-block bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-medium">
                        {{ $producto->category->name }}
                    </div>
                @else
                    <p class="text-gray-500 italic">Sin categoría</p>
                @endif
            </div>

            <!-- Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Estado</h2>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Estado:</span>
                        @if($producto->active)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">✓ Activo</span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">✗ Inactivo</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Destacado:</span>
                        @if($producto->featured)
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">⭐ Sí</span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">○ No</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Estadísticas</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Vistas</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $producto->views }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Calificación</p>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-bold text-gray-900">{{ $producto->rating }}</span>
                            <span class="text-yellow-500">⭐</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Información</h2>
                <div class="space-y-2 text-sm">
                    <p class="text-gray-600">
                        <strong>Creado:</strong><br>
                        {{ $producto->created_at->format('d/m/Y H:i:s') }}
                    </p>
                    <p class="text-gray-600">
                        <strong>Última actualización:</strong><br>
                        {{ $producto->updated_at->format('d/m/Y H:i:s') }}
                    </p>
                    @if($producto->deleted_at)
                        <p class="text-red-600">
                            <strong>Eliminado:</strong><br>
                            {{ $producto->deleted_at->format('d/m/Y H:i:s') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

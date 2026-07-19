@props([
    'title' => null,
    'subtitle' => null,
    'images' => [],
    'columns' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    'gap' => 'gap-4',
])

<!-- Galería de Imágenes con GLightbox -->
<div {{ $attributes->merge(['class' => 'gallery-container']) }}>
    @if($title)
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $title }}</h2>
            @if($subtitle)
                <p class="text-gray-600">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    @if(count($images) > 0)
        <div class="grid {{ $columns }} {{ $gap }}">
            @foreach($images as $image)
                <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300" data-aos="fade-up">
                    <a href="{{ $image['full'] ?? $image['src'] ?? $image }}" 
                       class="glightbox"
                       @if(isset($image['title']) || isset($image['alt']))
                           data-title="{{ $image['title'] ?? $image['alt'] ?? '' }}"
                       @endif
                       @if(isset($image['description']))
                           data-description="{{ $image['description'] }}"
                       @endif>
                        <img 
                            src="{{ $image['thumb'] ?? $image['src'] ?? $image }}" 
                            alt="{{ $image['alt'] ?? $image['title'] ?? 'Imagen galería' }}"
                            class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300"
                        >
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                            <div class="text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <i class="fas fa-search-plus text-white text-3xl mb-2"></i>
                                <p class="text-white text-sm font-semibold">Ver imagen</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-images text-gray-300 text-5xl mb-4"></i>
            <p class="text-gray-500">No hay imágenes disponibles</p>
        </div>
    @endif
</div>

<!-- Estilos específicos para la galería -->
<style>
    .gallery-container img {
        transition: transform 0.3s ease;
    }

    .glightbox:hover {
        text-decoration: none;
    }

    /* Estilos personalizados para GLightbox */
    .gslide {
        background: rgba(0, 0, 0, 0.95) !important;
    }

    .gslide-inner-image {
        animation: zoomIn 0.3s ease-in-out;
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.8);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

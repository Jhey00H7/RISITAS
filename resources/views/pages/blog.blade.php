@extends('layouts.app')

@section('title', 'Blog - RISITAS')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Blog de RISITAS</h1>
            <p class="text-orange-100">Recomendaciones, noticias y actividades de nuestra librería</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Blog Posts -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Featured Post -->
                <article class="card overflow-hidden">
                    <div class="relative h-64 bg-gray-300 overflow-hidden">
                        <img src="https://via.placeholder.com/600x400?text=Featured+Post" alt="" class="w-full h-full object-cover hover:scale-105 transition">
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-4 py-1 rounded-full text-xs font-bold">DESTACADO</div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-3 text-sm text-gray-600">
                            <span><i class="fas fa-calendar mr-1"></i> 15 Dic 2024</span>
                            <span><i class="fas fa-user mr-1"></i> RISITAS</span>
                            <span><i class="fas fa-tag mr-1"></i> Recomendaciones</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3 hover:text-orange-500 cursor-pointer">
                            Los 10 Mejores Libros de 2024 que Debes Leer
                        </h2>
                        <p class="text-gray-600 mb-4">
                            Hemos seleccionado cuidadosamente los 10 mejores libros del año. Desde novelas cautivadoras hasta ensayos inspiradores, descubre nuestras recomendaciones que transformarán tu forma de ver el mundo...
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <img src="https://via.placeholder.com/40" alt="" class="w-10 h-10 rounded-full">
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Equipo RISITAS</p>
                                    <p class="text-xs text-gray-600">Editor</p>
                                </div>
                            </div>
                            <a href="#" class="text-orange-500 font-bold hover:text-orange-600">Leer Más →</a>
                        </div>
                    </div>
                </article>

                <!-- Blog Posts Grid -->
                <div class="space-y-6">
                    @foreach(range(1, 6) as $i)
                        <article class="card p-6 hover:shadow-lg transition">
                            <div class="flex gap-6">
                                <!-- Image -->
                                <div class="hidden sm:block w-32 h-32 bg-gray-300 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="https://via.placeholder.com/150?text=Post+{{ $i }}" alt="" class="w-full h-full object-cover">
                                </div>

                                <!-- Content -->
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2 text-xs text-gray-600">
                                        <span><i class="fas fa-calendar mr-1"></i> {{ date('d M Y', strtotime("-$i days")) }}</span>
                                        <span><i class="fas fa-tag mr-1"></i> 
                                            @php
                                                $categories = ['Recomendaciones', 'Eventos', 'Promociones', 'Literatura', 'Educación'];
                                            @endphp
                                            {{ $categories[$i % 5] }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-orange-500 cursor-pointer">
                                        @php
                                            $titles = [
                                                'Guía Completa: Cómo Elegir el Libro Perfecto',
                                                'Conferencia de Autores Locales en Catac',
                                                'Promoción: 30% descuento en Literatura Infantil',
                                                'La Importancia de la Lectura en la Educación',
                                                'Nuevas Incorporaciones al Catálogo'
                                            ];
                                        @endphp
                                        {{ $titles[$i % 5] }}
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-3">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Descubre más sobre este tema fascinante en nuestro blog...
                                    </p>
                                    <a href="#" class="inline-block text-orange-500 font-bold text-sm hover:text-orange-600">
                                        Leer Más <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-between items-center">
                    <button class="btn-secondary">← Anterior</button>
                    <div class="flex gap-2">
                        @for($i = 1; $i <= 3; $i++)
                            <button class="w-10 h-10 {{ $i == 1 ? 'bg-orange-500 text-white' : 'border border-gray-300 text-gray-700' }} rounded-lg hover:border-orange-500">
                                {{ $i }}
                            </button>
                        @endfor
                    </div>
                    <button class="btn-secondary">Siguiente →</button>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-1 space-y-6">
                <!-- Search -->
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Buscar</h3>
                    <input type="text" placeholder="Buscar artículos..." class="input-field w-full">
                </div>

                <!-- Categories -->
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Categorías</h3>
                    <ul class="space-y-2">
                        @php
                            $categories = [
                                ['name' => 'Recomendaciones', 'count' => 28],
                                ['name' => 'Eventos', 'count' => 12],
                                ['name' => 'Promociones', 'count' => 15],
                                ['name' => 'Literatura', 'count' => 34],
                                ['name' => 'Educación', 'count' => 21],
                            ]
                        @endphp
                        @foreach($categories as $cat)
                            <li>
                                <a href="#" class="flex justify-between text-sm text-gray-600 hover:text-orange-500">
                                    <span>{{ $cat['name'] }}</span>
                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs font-bold">{{ $cat['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Posts -->
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Artículos Recientes</h3>
                    <ul class="space-y-3">
                        @foreach(range(1, 4) as $i)
                            <li class="pb-3 border-b border-gray-100 last:border-0">
                                <a href="#" class="text-sm font-semibold text-gray-800 hover:text-orange-500 line-clamp-2">
                                    Artículo Reciente Número {{ $i }}
                                </a>
                                <p class="text-xs text-gray-600 mt-1">{{ $i }} días atrás</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="card p-6 bg-gradient-to-r from-orange-400 to-orange-600 text-white">
                    <h3 class="text-lg font-bold mb-4">Suscríbete</h3>
                    <p class="text-sm text-orange-100 mb-4">
                        Recibe nuestros artículos y recomendaciones directamente en tu correo.
                    </p>
                    <div class="space-y-2">
                        <input type="email" placeholder="tu@email.com" class="w-full px-3 py-2 rounded-lg text-gray-800 text-sm focus:outline-none">
                        <button class="w-full bg-white text-orange-600 font-bold py-2 rounded-lg hover:bg-gray-100 transition text-sm">
                            Suscribirse
                        </button>
                    </div>
                </div>

                <!-- Popular Tags -->
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Etiquetas Populares</h3>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $tags = ['Ficción', 'No Ficción', 'Educativo', 'Infantil', 'Clásicos', 'Bestseller', 'Promociones', 'Eventos', 'Literatura', 'Reseñas'];
                        @endphp
                        @foreach($tags as $tag)
                            <a href="#" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs hover:bg-orange-100 hover:text-orange-600 transition">
                                #{{ $tag }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection

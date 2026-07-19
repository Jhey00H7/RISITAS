@extends('layouts.app')

@section('title', 'Demo - Galería de Imágenes')

@section('content')
<div class="bg-gradient-to-br from-orange-50 to-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-16 text-center" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                🖼️ Galería de Imágenes
            </h1>
            <p class="text-xl text-gray-600">
                Ejemplo de uso del componente <span class="font-mono bg-orange-100 px-2 py-1 rounded">&lt;x-gallery&gt;</span>
            </p>
        </div>

        <!-- Demo 1: Galería Simple -->
        <section class="mb-20" data-aos="fade-up">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    📸 Demo 1: Galería Simple
                </h2>
                <p class="text-gray-600 mb-6">
                    La forma más simple de usar la galería. Solo proporciona un array de URLs de imágenes.
                </p>
                
                <div class="bg-gray-100 p-6 rounded-lg mb-6">
                    <pre><code class="text-sm text-gray-800">&lt;x-gallery 
    :images="['img1.jpg', 'img2.jpg', 'img3.jpg']"
/&gt;</code></pre>
                </div>

                <!-- Resultado -->
                <x-gallery 
                    title="Ejemplo Simple"
                    :images="[
                        'https://images.unsplash.com/photo-1507842217343-583b28daf45e?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop',
                    ]"
                    columns="grid-cols-1 md:grid-cols-2 lg:grid-cols-3"
                />
            </div>
        </section>

        <!-- Demo 2: Galería con Títulos -->
        <section class="mb-20" data-aos="fade-up">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    📷 Demo 2: Galería con Títulos y Descripciones
                </h2>
                <p class="text-gray-600 mb-6">
                    Agregar títulos y descripciones a cada imagen para mayor contexto.
                </p>
                
                <div class="bg-gray-100 p-6 rounded-lg mb-6">
                    <pre><code class="text-sm text-gray-800">&lt;x-gallery 
    title="Mi Galería"
    subtitle="Fotos lindas"
    :images="[
        [
            'src' => 'img1.jpg',
            'title' => 'Título 1',
            'description' => 'Descripción 1'
        ],
        // ...
    ]"
/&gt;</code></pre>
                </div>

                <!-- Resultado -->
                @php
                    $galleryImages = [
                        [
                            'full' => 'https://images.unsplash.com/photo-1507842217343-583b28daf45e?w=1200&h=900&fit=crop',
                            'thumb' => 'https://images.unsplash.com/photo-1507842217343-583b28daf45e?w=400&h=300&fit=crop',
                            'title' => 'Librería',
                            'description' => 'Ambiente acogedor de lectura',
                            'alt' => 'Librería interior'
                        ],
                        [
                            'full' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1200&h=900&fit=crop',
                            'thumb' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=300&fit=crop',
                            'title' => 'Libros Antiguos',
                            'description' => 'Colección especial de ediciones',
                            'alt' => 'Libros vintage'
                        ],
                        [
                            'full' => 'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=1200&h=900&fit=crop',
                            'thumb' => 'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=400&h=300&fit=crop',
                            'title' => 'Lectura',
                            'description' => 'El placer de leer',
                            'alt' => 'Persona leyendo'
                        ],
                    ];
                @endphp

                <x-gallery 
                    title="Galería Completa"
                    subtitle="Con títulos y descripciones"
                    :images="$galleryImages"
                    columns="grid-cols-1 md:grid-cols-2 lg:grid-cols-3"
                />
            </div>
        </section>

        <!-- Demo 3: Galería 2 Columnas -->
        <section class="mb-20" data-aos="fade-up">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    🎨 Demo 3: Galería 2 Columnas
                </h2>
                <p class="text-gray-600 mb-6">
                    Personaliza el número de columnas con la propiedad <code class="bg-gray-100 px-2 py-1 rounded">columns</code>.
                </p>

                <x-gallery 
                    title="Galería 2 Columnas"
                    :images="[
                        'https://images.unsplash.com/photo-1507842217343-583b28daf45e?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=400&h=300&fit=crop',
                        'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?w=400&h=300&fit=crop',
                    ]"
                    columns="grid-cols-1 md:grid-cols-2"
                />
            </div>
        </section>

        <!-- Características -->
        <section class="mb-20" data-aos="fade-up">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-8 rounded-lg shadow-lg text-white">
                <h2 class="text-2xl font-bold mb-6">✨ Características de GLightbox</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Zoom Automático</h3>
                            <p class="text-sm opacity-90">Amplía imágenes al hacer clic</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Navegación Fácil</h3>
                            <p class="text-sm opacity-90">Flechas o teclado para cambiar</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Responsive</h3>
                            <p class="text-sm opacity-90">Funciona perfecto en móviles</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Swipe Táctil</h3>
                            <p class="text-sm opacity-90">Desliza para cambiar fotos</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Animaciones Suaves</h3>
                            <p class="text-sm opacity-90">Transiciones elegantes</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-semibold">Muy Ligera</h3>
                            <p class="text-sm opacity-90">Solo 7KB de tamaño</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Instrucciones de Uso -->
        <section class="mb-20" data-aos="fade-up">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">📚 Instrucciones de Uso</h2>
                
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">1️⃣ Forma Más Simple</h3>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <pre><code class="text-sm">&lt;x-gallery :images="['img1.jpg', 'img2.jpg']" /&gt;</code></pre>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">2️⃣ Con Títulos</h3>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <pre><code class="text-sm">&lt;x-gallery 
    title="Mi Galería"
    :images="[
        ['src' => 'img1.jpg', 'title' => 'Foto 1'],
    ]"
/&gt;</code></pre>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">3️⃣ HTML Directo</h3>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <pre><code class="text-sm">&lt;a href="imagen.jpg" class="glightbox"&gt;
    &lt;img src="preview.jpg"&gt;
&lt;/a&gt;</code></pre>
                        </div>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                    <p class="text-blue-900">
                        <strong>💡 Tip:</strong> Sube imágenes a <code class="bg-white px-2 py-1 rounded">public/images/</code> y úsalas con <code class="bg-white px-2 py-1 rounded">asset('images/...')</code>
                    </p>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <div class="text-center mb-20" data-aos="zoom-in">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-12 rounded-lg shadow-lg text-white">
                <h2 class="text-3xl font-bold mb-4">¿Listo para usar?</h2>
                <p class="text-lg mb-6 opacity-90">Lee la guía completa para más detalles</p>
                <div class="flex flex-col md:flex-row justify-center gap-4">
                    <a href="/blog" class="inline-flex items-center justify-center px-6 py-3 bg-white text-orange-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-arrow-left mr-2"></i> Volver
                    </a>
                    <a href="https://github.com/mcstrangleland/glightbox" target="_blank" class="inline-flex items-center justify-center px-6 py-3 bg-orange-700 hover:bg-orange-800 font-semibold rounded-lg transition">
                        Ver Documentación <i class="fas fa-external-link-alt ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

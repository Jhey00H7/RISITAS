@extends('layouts.app')

@section('title', 'Sobre Nosotros - RISITAS')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Sobre RISITAS</h1>
            <p class="text-orange-100">Conoce la historia detrás de tu librería de confianza</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Story Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Nuestra Historia</h2>
                <p class="text-gray-600 mb-4">
                    RISITAS fue fundada el 07 de enero de 2024, con la visión de ser líderes en la región en la venta de productos educativos. Ubicados en Catac, Recuay, Áncash, nos hemos comprometido a brindar productos de calidad con un servicio cercano y eficiente.
                </p>
                <p class="text-gray-600 mb-4">
                    Nuestro equipo está compuesto por profesionales dedicados a la educación y la lectura, que trabajan día a día para ofrecer la mejor experiencia de compra a nuestros clientes.
                </p>
                <p class="text-gray-600">
                    Creemos que el acceso a libros y material educativo de calidad es fundamental para el desarrollo de nuestra comunidad. Por eso, nos esforzamos constantemente por ampliar nuestro catálogo y mejorar nuestros servicios.
                </p>
            </div>
            <div class="bg-gradient-to-br from-orange-400 to-orange-600 rounded-lg h-96 flex items-center justify-center">
                <i class="fas fa-store text-9xl text-white opacity-20"></i>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <!-- Mission -->
            <div class="card p-8">
                <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-bullseye text-2xl text-orange-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Misión</h3>
                <p class="text-gray-600">
                    Brindar productos de calidad con servicio cercano, eficiente y comprometido con la educación y la lectura.
                </p>
            </div>

            <!-- Vision -->
            <div class="card p-8">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-eye text-2xl text-blue-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Visión</h3>
                <p class="text-gray-600">
                    Ser líderes en la región en venta de productos educativos, con alto nivel de confianza y servicio.
                </p>
            </div>
        </div>

        <!-- Team -->
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Nuestro Equipo</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $team = [
                        ['name' => 'Anggie Gabriel León', 'role' => 'Administradora', 'icon' => 'fa-user-tie'],
                        ['name' => 'Taina León Huamán', 'role' => 'Almacén', 'icon' => 'fa-boxes'],
                        ['name' => 'Tatiana Gabriel León', 'role' => 'Ventas', 'icon' => 'fa-handshake'],
                        ['name' => 'Nayeli Tuya', 'role' => 'Ayudante', 'icon' => 'fa-user-check'],
                    ]
                @endphp

                @foreach($team as $member)
                    <div class="card p-6 text-center">
                        <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas {{ $member['icon'] }} text-2xl text-orange-500"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $member['name'] }}</h3>
                        <p class="text-sm text-orange-500 font-semibold">{{ $member['role'] }}</p>
                        <p class="text-xs text-gray-600 mt-2">Dedicada a ofrecer el mejor servicio</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Values -->
        <section class="bg-gray-50 rounded-lg p-12 mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Nuestros Valores</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-heart text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Pasión</h3>
                    <p class="text-gray-600 text-sm">Nos apasiona servir a nuestra comunidad</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Confianza</h3>
                    <p class="text-gray-600 text-sm">Basamos nuestro negocio en la confianza</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-star text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Calidad</h3>
                    <p class="text-gray-600 text-sm">Ofrecemos siempre los mejores productos</p>
                </div>
            </div>
        </section>

        <!-- Numbers -->
        <section class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Números que nos Respaldan</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <p class="text-4xl font-bold text-orange-500">1,234+</p>
                    <p class="text-gray-600">Clientes Satisfechos</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-orange-500">5,000+</p>
                    <p class="text-gray-600">Productos en Catálogo</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-orange-500">4.9/5</p>
                    <p class="text-gray-600">Calificación Promedio</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-orange-500">24h</p>
                    <p class="text-gray-600">Entrega Local</p>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <div class="bg-orange-500 text-white rounded-lg p-12 text-center">
            <h2 class="text-3xl font-bold mb-4">¿Listo para Comenzar?</h2>
            <p class="text-orange-100 mb-8">Explora nuestro catálogo completo de productos educativos</p>
            <a href="/productos" class="inline-block bg-white text-orange-500 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                Ir al Catálogo
            </a>
        </div>
    </div>
@endsection

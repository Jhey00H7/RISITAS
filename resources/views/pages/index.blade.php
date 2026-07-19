@extends('layouts.app')

@section('title', 'RISITAS - Librería en Catac, Recuay')
@section('meta_description', 'RISITAS: Tu librería en Catac, Recuay. Ofrecemos libros, material educativo y artículos de papelería con servicio de calidad.')

@section('content')
    @php $heroLogo = file_exists(public_path('images/logo-risitas.png')) ? asset('images/logo-risitas.png') : null; @endphp
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-orange-600 via-orange-500 to-amber-400 text-white py-20 md:py-32">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.24),_transparent_45%)]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-10 items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-4 rounded-full bg-white/15 px-5 py-3 backdrop-blur-sm shadow-lg shadow-black/10">
                        <div class="h-16 w-16 rounded-2xl bg-white/20 border border-white/30 flex items-center justify-center overflow-hidden">
                            @if($heroLogo)
                                <img src="{{ $heroLogo }}" alt="Logo RISITAS" class="h-full w-full object-contain">
                            @else
                                <i class="fas fa-book text-white text-2xl"></i>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-orange-100">Marca local de confianza</p>
                            <h2 class="text-2xl font-bold text-white">Librería <span class="text-yellow-200">RISITAS</span></h2>
                        </div>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                        Encuentra tus libros, materiales y regalos favoritos en <span class="text-yellow-200">RISITAS</span>
                    </h1>
                    <p class="text-lg md:text-xl text-orange-50 max-w-2xl">
                        Una experiencia de compra ágil, segura y con envío rápido para estudiantes, docentes y familias.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/productos" class="inline-block bg-white text-orange-600 font-bold py-3 px-8 rounded-full hover:bg-gray-100 transition text-center shadow-lg">
                            Ver catálogo
                        </a>
                        <a href="#sobre" class="inline-block border-2 border-white text-white font-bold py-3 px-8 rounded-full hover:bg-white hover:text-orange-600 transition text-center">
                            Conoce más
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-orange-50">
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm border border-white/15">
                            <p class="font-semibold">Entrega Express</p>
                            <p class="mt-1 text-orange-100">En Catac en menos de 24 horas.</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm border border-white/15">
                            <p class="font-semibold">Pago Seguro</p>
                            <p class="mt-1 text-orange-100">Múltiples formas de pago confiables.</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm border border-white/15">
                            <p class="font-semibold">Atención Cercana</p>
                            <p class="mt-1 text-orange-100">Soporte directo para cada pedido.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/30 bg-white/15 p-5 backdrop-blur-lg shadow-2xl">
                    <div id="hero-slider" class="space-y-4">
                        <div class="rounded-2xl bg-white/90 p-5 text-gray-800 shadow-lg">
                            <div class="flex items-center justify-between mb-3">
                                <span class="rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">Promoción</span>
                                <span class="text-xs text-gray-500">Oferta de la semana</span>
                            </div>
                            <h3 class="text-xl font-bold">Material escolar con descuentos especiales</h3>
                            <p class="text-sm text-gray-600 mt-2">Aprovecha precios atractivos en cuadernos, folders y accesorios.</p>
                        </div>
                        <div class="rounded-2xl bg-orange-500/90 p-5 text-white shadow-lg hidden">
                            <div class="flex items-center justify-between mb-3">
                                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-bold">Novedad</span>
                                <span class="text-xs text-orange-50">Llegan cada semana</span>
                            </div>
                            <h3 class="text-xl font-bold">Nuevos ingresos para estudiantes y docentes</h3>
                            <p class="text-sm text-orange-50 mt-2">Descubre libros y recursos actualizados para tus clases.</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-600/90 p-5 text-white shadow-lg hidden">
                            <div class="flex items-center justify-between mb-3">
                                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-bold">Servicio</span>
                                <span class="text-xs text-emerald-50">Compra fácil</span>
                            </div>
                            <h3 class="text-xl font-bold">Checkout simple y rápido</h3>
                            <p class="text-sm text-emerald-50 mt-2">Completa tu pedido en pocos pasos y sigue tu compra desde tu perfil.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center mx-auto">
                        <i class="fas fa-truck text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Entrega Rápida</h3>
                    <p class="text-gray-600">Entregamos en la localidad en 24 horas. También disponible pago contraentrega.</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center mx-auto">
                        <i class="fas fa-shield-alt text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Compra Segura</h3>
                    <p class="text-gray-600">Tus datos están protegidos. Múltiples opciones de pago seguras.</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center mx-auto">
                        <i class="fas fa-headset text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Soporte 24/7</h3>
                    <p class="text-gray-600">Estamos disponibles en WhatsApp y correo para ayudarte.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Productos Destacados</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Descubre nuestros libros y artículos más populares. Constantemente actualizamos nuestro catálogo.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="group overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                        <div class="relative h-64 overflow-hidden bg-gray-200">
                            <img src="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" alt="{{ $product->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                            @if($product->discount_percent > 0)
                                <div class="absolute right-3 top-3 rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">-{{ $product->discount_percent }}%</div>
                            @endif
                            <div class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-gray-700">{{ $product->stock > 0 ? 'En stock' : 'Sin stock' }}</div>
                        </div>
                        <div class="space-y-3 p-4">
                            <h3 class="line-clamp-2 font-bold text-gray-800">{{ $product->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $product->author ?? 'RISITAS' }}</p>
                            <div class="flex items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star {{ $i < floor($product->rating) ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                                @endfor
                                <span class="text-xs text-gray-600">({{ $product->views }} vistas)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xl font-bold text-orange-500">S/ {{ number_format($product->price, 2) }}</span>
                                @if($product->discount_percent > 0)
                                    <span class="text-sm text-gray-500 line-through">S/ {{ number_format($product->price / (1 - ($product->discount_percent / 100)), 2) }}</span>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <a href="/productos/{{ $product->id }}" class="flex-1 btn-view-premium text-sm text-center"><i class="fas fa-eye"></i> Ver</a>
                                <button type="button" data-add-to-cart data-product-id="{{ $product->id }}" data-price="{{ $product->price }}" data-title="{{ $product->title }}" data-image="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" class="flex-1 btn-cart-premium text-sm"><i class="fas fa-shopping-cart"></i><span data-cart-label>Agregar</span></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- See More Button -->
            <div class="text-center mt-12">
                <a href="/productos" class="btn-primary inline-block">Ver Todos los Productos</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Nuestras Categorías</h2>
                <p class="text-gray-600">Encontrá lo que necesitás en nuestras categorías</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                    <a href="/productos?category[]={{ $category->slug }}" class="group">
                        <div class="bg-gray-100 rounded-lg p-6 text-center hover:bg-orange-100 transition">
                            <i class="fas fa-book-open text-3xl text-orange-500 mb-3 group-hover:scale-125 transition"></i>
                            <h3 class="font-bold text-gray-800 text-sm">{{ $category->name }}</h3>
                            <p class="text-xs text-gray-600">@if(method_exists($category, 'products')){{ $category->products()->count() }}@endif productos</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Más vendidos</h2>
                    <p class="text-gray-600">Los productos que más eligen nuestros clientes.</p>
                </div>
                <a href="/productos" class="text-orange-500 font-semibold">Ver todos</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($bestsellers as $product)
                    <div class="rounded-2xl border border-gray-100 bg-gray-50 p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Top</span>
                            <span class="text-xs text-gray-500">{{ $product->views }} vistas</span>
                        </div>
                        <h3 class="font-semibold text-gray-800">{{ $product->title }}</h3>
                        <p class="mt-2 text-sm text-gray-600">S/ {{ number_format($product->price, 2) }}</p>
                        <a href="/productos/{{ $product->id }}" class="mt-4 inline-flex items-center text-orange-500 font-semibold">Ver producto <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- New Products -->
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Nuevos ingresos</h2>
                    <p class="text-gray-600">Descubre lo último en libros y material educativo.</p>
                </div>
                <a href="/productos" class="text-orange-500 font-semibold">Explorar</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($newProducts as $product)
                    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Nuevo</span>
                            <span class="text-xs text-gray-500">{{ $product->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-800">{{ $product->title }}</h3>
                        <p class="mt-2 text-sm text-gray-600">S/ {{ number_format($product->price, 2) }}</p>
                        <a href="/productos/{{ $product->id }}" class="mt-4 inline-flex items-center text-orange-500 font-semibold">Ver producto <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Promotions -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-r from-orange-500 to-amber-400 p-8 text-white shadow-2xl">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                    <div>
                        <h2 class="text-3xl font-bold">Promociones en material escolar</h2>
                        <p class="mt-2 text-orange-50">Ahorra con descuentos seleccionados en productos de papelería y útiles.</p>
                    </div>
                    <a href="/productos" class="rounded-full bg-white px-6 py-3 font-semibold text-orange-600">Ver ofertas</a>
                </div>
            </div>
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($promos as $product)
                    <div class="rounded-2xl border border-orange-100 bg-gray-50 p-4 shadow-sm">
                        <p class="text-sm font-semibold text-orange-500">Oferta</p>
                        <h3 class="mt-2 font-semibold text-gray-800">{{ $product->title }}</h3>
                        <p class="mt-2 text-sm text-gray-600">Hasta {{ $product->discount_percent }}% de descuento</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm"><div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-orange-100 text-orange-500"><i class="fas fa-bolt"></i></div><h3 class="text-xl font-bold text-gray-800">Compra ágil</h3><p class="mt-2 text-gray-600">Proceso rápido, carrito simple y confirmación inmediata en cada pedido.</p></div>
                <div class="rounded-2xl bg-white p-6 shadow-sm"><div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600"><i class="fas fa-leaf"></i></div><h3 class="text-xl font-bold text-gray-800">Productos de calidad</h3><p class="mt-2 text-gray-600">Seleccionamos artículos pensados para educar, leer y trabajar con tranquilidad.</p></div>
                <div class="rounded-2xl bg-white p-6 shadow-sm"><div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600"><i class="fas fa-comments"></i></div><h3 class="text-xl font-bold text-gray-800">Atención cercana</h3><p class="mt-2 text-gray-600">Tu compra es atendida con cercanía, confianza y soporte en cada etapa.</p></div>
            </div>
        </div>
    </section>

    <!-- Reviews -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-800">Opiniones de clientes</h2>
                <p class="text-gray-600">Lo que dicen las personas que confían en RISITAS.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-6 shadow-sm"><p class="text-gray-600">“La experiencia de compra fue muy sencilla, recibí mi pedido rápido y todo llegó perfecto.”</p><div class="mt-4 flex items-center gap-2 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="mt-3 font-semibold text-gray-800">— María P.</p></div>
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-6 shadow-sm"><p class="text-gray-600">“Siempre encuentro materiales para mis clases y el envío fue puntual. Muy recomendable.”</p><div class="mt-4 flex items-center gap-2 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="mt-3 font-semibold text-gray-800">— José C.</p></div>
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-6 shadow-sm"><p class="text-gray-600">“Me encanta que puedan ver el estado del pedido y la atención sea tan cercana.”</p><div class="mt-4 flex items-center gap-2 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="mt-3 font-semibold text-gray-800">— Elena R.</p></div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="sobre" class="py-16 md:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Image -->
                <div class="hidden md:block">
                    <div class="bg-gradient-to-br from-orange-400 to-orange-600 rounded-lg h-96 flex items-center justify-center">
                        <i class="fas fa-store text-9xl text-white opacity-30"></i>
                    </div>
                </div>

                <!-- Content -->
                <div class="space-y-6">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Sobre RISITAS</h2>
                    <p class="text-gray-600 leading-relaxed">
                        RISITAS es una librería ubicada en Catac, Recuay, Áncash, Perú. Desde nuestra fundación el 07 de enero de 2024, nos hemos comprometido a ser líderes en la región en la venta de productos educativos con un alto nivel de confianza y servicio.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        <strong>Nuestra Misión:</strong> Brindar productos de calidad con servicio cercano, eficiente y comprometido con la educación y la lectura.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        <strong>Nuestra Visión:</strong> Ser líderes en la región en venta de productos educativos, con alto nivel de confianza y servicio.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div>
                            <p class="text-2xl font-bold text-orange-500">1,234+</p>
                            <p class="text-gray-600">Clientes Satisfechos</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-orange-500">5,000+</p>
                            <p class="text-gray-600">Productos en Catálogo</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-orange-500">4.9/5</p>
                            <p class="text-gray-600">Calificación Promedio</p>
                        </div>
                    </div>
                    <a href="/nosotros" class="btn-primary inline-block">Conoce Más Sobre Nosotros</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-orange-500 text-white py-16 md:py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Mantente Informado</h2>
            <p class="text-orange-100 mb-8">Suscríbete a nuestro newsletter para recibir promociones exclusivas, recomendaciones de libros y novedades.</p>
            
            <form class="flex flex-col sm:flex-row gap-3 justify-center">
                @csrf
                <input type="email" placeholder="Tu correo electrónico" class="flex-1 px-4 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300" required>
                <button type="submit" class="bg-white text-orange-500 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                    Suscribirse
                </button>
            </form>
            <p class="text-xs text-orange-100 mt-4">No compartiemos tu correo. Puedes desuscribirte en cualquier momento.</p>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">¿Listo para Comenzar?</h2>
            <p class="text-gray-600 mb-8">Explora nuestro catálogo completo y encuentra los libros que buscas.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/productos" class="btn-primary">Explorar Catálogo</a>
                <a href="/contacto" class="btn-secondary">Contáctanos</a>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        window.updateCartCount();

        const slides = Array.from(document.querySelectorAll('#hero-slider > div'));
        if (slides.length) {
            let currentSlide = 0;
            setInterval(() => {
                slides.forEach((slide, index) => slide.classList.toggle('hidden', index !== currentSlide));
                currentSlide = (currentSlide + 1) % slides.length;
            }, 4000);
        }
    </script>
@endsection

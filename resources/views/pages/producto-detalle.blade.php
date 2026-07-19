@extends('layouts.app')

@section('title', 'Detalle del Producto - RISITAS')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-gray-600 hover:text-orange-500">Inicio</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <a href="/productos" class="text-gray-600 hover:text-orange-500">Productos</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800 font-semibold">Detalle del Producto</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="sticky top-20">
                    <div class="bg-gray-200 rounded-lg overflow-hidden mb-4 h-96 flex items-center justify-center">
                        <img src="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <!-- Category & Rating -->
                <div class="flex items-center justify-between">
                    <span class="inline-block bg-orange-100 text-orange-700 px-4 py-1 rounded-full text-sm font-semibold">
                        {{ $product->category->name ?? 'General' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <div class="flex gap-1">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star {{ $i < round($product->rating) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600">({{ intval($product->rating * 50) }} reseñas)</span>
                    </div>
                </div>

                <!-- Title & Author -->
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">
                        {{ $product->title }}
                    </h1>
                    <p class="text-lg text-gray-600">
                        por <span class="font-semibold">{{ $product->author ?? 'RISITAS' }}</span>
                    </p>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg">
                    <div class="flex items-end gap-3 mb-4">
                        <span class="text-4xl font-bold text-orange-500">S/ {{ number_format($product->price, 2) }}</span>
                        @if($product->discount_percent > 0)
                            <span class="text-lg text-gray-500 line-through">S/ {{ number_format($product->price / (1 - ($product->discount_percent / 100)), 2) }}</span>
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">-{{ $product->discount_percent }}%</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-check-circle {{ $product->stock > 0 ? 'text-green-500' : 'text-orange-500' }} mr-2"></i>
                        {{ $product->stock > 0 ? 'En stock (' . $product->stock . ' disponibles)' : 'Sin stock' }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 font-semibold">ISBN</p>
                        <p class="text-lg font-bold text-gray-800">{{ $product->isbn ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 font-semibold">Editorial</p>
                        <p class="text-lg font-bold text-gray-800">{{ $product->publisher ?? 'RISITAS' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 font-semibold">Páginas</p>
                        <p class="text-lg font-bold text-gray-800">{{ $product->pages ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 font-semibold">Año Publicación</p>
                        <p class="text-lg font-bold text-gray-800">{{ $product->publication_year ?? 'N/A' }}</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800 mb-3">Descripción</h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $product->long_description ?? $product->description ?? 'Producto disponible en RISITAS.' }}
                    </p>
                </div>

                <!-- Actions -->
                <div class="space-y-3">
                    <div class="flex gap-3">
                        <div class="flex items-center gap-2 border border-gray-300 rounded-lg p-2">
                            <button class="px-3" onclick="decreaseQty()">-</button>
                            <input type="number" id="quantity" value="1" class="w-12 text-center border-0" readonly>
                            <button class="px-3" onclick="increaseQty()">+</button>
                        </div>
                        <button type="button" data-add-to-cart data-product-id="{{ $product->id }}" data-price="{{ $product->price }}" data-title="{{ $product->title }}" data-image="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" data-quantity-target="quantity" class="flex-1 btn-cart-premium flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-cart"></i>
                            <span data-cart-label>Agregar al carrito</span>
                        </button>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex-1 btn-outline flex items-center justify-center gap-2">
                            <i class="fas fa-heart"></i> Agregar a Favoritos
                        </button>
                        <button class="flex-1 btn-secondary flex items-center justify-center gap-2">
                            <i class="fas fa-share-alt"></i> Compartir
                        </button>
                    </div>
                </div>

                <!-- Features -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-900">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <strong>Envío gratis en Catac</strong> | Entrega en 24 horas
                    </p>
                </div>

                <!-- Share -->
                <div class="flex gap-2 pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600 font-semibold">Compartir:</p>
                    <a href="#" class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs hover:bg-blue-700">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-xs hover:bg-green-700">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center text-white text-xs hover:bg-blue-500">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabs Section -->
        <div class="mt-16 border-b border-gray-200">
            <div class="flex gap-8">
                <button id="tab-reviews-btn" class="py-4 px-1 border-b-2 border-orange-500 text-orange-500 font-bold" onclick="switchTab('reviews')">
                    Reseñas (234)
                </button>
                <button id="tab-details-btn" class="py-4 px-1 text-gray-600 font-bold" onclick="switchTab('details')">
                    Información Adicional
                </button>
                <button id="tab-shipping-btn" class="py-4 px-1 text-gray-600 font-bold" onclick="switchTab('shipping')">
                    Envío y Devoluciones
                </button>
            </div>
        </div>

        <!-- Reviews Tab -->
        <div id="reviews-tab" class="mt-8">
            <!-- Review Summary -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <p class="text-5xl font-bold text-gray-800">4.8</p>
                    <div class="flex gap-1 my-2">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star text-yellow-400"></i>
                        @endfor
                    </div>
                    <p class="text-sm text-gray-600">234 reseñas verificadas</p>
                </div>

                <div class="md:col-span-3">
                    @foreach([5 => 180, 4 => 40, 3 => 10, 2 => 3, 1 => 1] as $stars => $count)
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm text-gray-600 w-12">{{ $stars }} ⭐</span>
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-400" style="width: {{ ($count / 234) * 100 }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Individual Reviews -->
            <div class="space-y-6">
                @foreach(range(1, 3) as $i)
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="font-bold text-gray-800">Usuario {{ $i }}</p>
                                <div class="flex gap-1 my-1">
                                    @for($j = 0; $j < (5 - ($i % 2)); $j++)
                                        <i class="fas fa-star text-yellow-400 text-xs"></i>
                                    @endfor
                                </div>
                                <p class="text-xs text-gray-600">Hace {{ $i }} semana(s)</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Excelente libro, muy recomendado para todos los que disfrutan de la literatura.
                        </p>
                        <div class="flex gap-4 text-sm text-gray-600">
                            <button class="hover:text-orange-500">👍 Útil ({{ rand(10, 50) }})</button>
                            <button class="hover:text-orange-500">👎 No útil</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Write Review Button -->
            <div class="mt-8 text-center">
                <button class="btn-primary">Escribir una Reseña</button>
            </div>
        </div>

        <div id="details-tab" class="mt-8 hidden">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Información Adicional</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 font-semibold mb-2">Descripción detallada</p>
                        <p class="text-gray-600">{{ $product->long_description ?? 'Este producto es ideal para estudiantes y lectores que buscan calidad y precio justo en RISITAS.' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 font-semibold mb-2">Características</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-2">
                            <li>Material duradero</li>
                            <li>Diseño pensado para escolares</li>
                            <li>Fácil de transportar</li>
                            <li>Garantía de satisfacción</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="shipping-tab" class="mt-8 hidden">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Envío y Devoluciones</h2>
                <p class="text-gray-600 mb-4">En RISITAS ofrecemos envíos rápidos dentro de Catac y opciones de envío a otras provincias. El pedido se procesa dentro de las 24 horas siguientes a la confirmación de pago.</p>
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">Envío local</h3>
                        <p class="text-sm text-gray-600">Entrega en Catac en 24 horas. Envío gratis para pedidos locales.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Envío nacional</h3>
                        <p class="text-sm text-gray-600">Entrega en 3-5 días hábiles. Tarifa estándar: S/ 20.00.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Devoluciones</h3>
                        <p class="text-sm text-gray-600">Devuelve tu producto en un plazo de 7 días si no estás satisfecho. Contáctanos para iniciar el proceso.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <section class="mt-20 bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Productos Relacionados</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(range(1, 4) as $i)
                    <div class="card overflow-hidden group">
                        <div class="relative h-64 bg-gray-200 overflow-hidden">
                            <img src="https://via.placeholder.com/300x400" alt="" class="w-full h-full object-cover group-hover:scale-110 transition">
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-800 text-sm mb-2">Libro Relacionado {{ $i }}</h3>
                            <p class="text-xs text-gray-600 mb-2">Autor</p>
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-orange-500">S/ 55.00</p>
                                <button class="btn-primary text-xs py-1 px-2">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        window.productItem = @json([
            'id' => $product->id,
            'title' => $product->title,
            'price' => $product->price,
            'image' => asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg'),
        ]);

        function increaseQty() {
            let qty = parseInt(document.getElementById('quantity').value);
            document.getElementById('quantity').value = qty + 1;
        }

        function decreaseQty() {
            let qty = parseInt(document.getElementById('quantity').value);
            if (qty > 1) {
                document.getElementById('quantity').value = qty - 1;
            }
        }

        function switchTab(tab) {
            const tabs = document.querySelectorAll('[id$="-tab"]');
            tabs.forEach(t => t.style.display = 'none');
            document.getElementById(tab + '-tab').style.display = 'block';

            document.querySelectorAll('[id$="-btn"]').forEach(btn => {
                btn.classList.remove('border-orange-500', 'text-orange-500');
                btn.classList.add('text-gray-600');
            });
            document.getElementById(`tab-${tab}-btn`).classList.add('border-orange-500', 'text-orange-500');
        }

        window.addEventListener('load', () => switchTab('reviews'));
    </script>
@endsection

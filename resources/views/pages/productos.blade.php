@extends('layouts.app')

@section('title', 'Catálogo de Productos - RISITAS')
@section('meta_description', 'Explora nuestro completo catálogo de libros, material educativo y artículos de papelería.')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-gray-600 hover:text-orange-500">Inicio</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800 font-semibold">Productos</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar - Filters -->
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-20 max-h-[calc(100vh-6rem)] overflow-hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-sliders-h text-orange-500 mr-2"></i>
                        Filtros
                    </h3>

                    <form method="GET" action="{{ route('productos') }}" class="overflow-y-auto pr-2" style="max-height: calc(100vh - 14rem);">
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Buscar</label>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Título, autor, ISBN..." class="input-field text-sm w-full">
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Categoría</label>
                            <div class="space-y-2 max-h-64 overflow-y-auto">
                                @foreach($categories as $category)
                                    <label class="flex items-center space-x-2 cursor-pointer">
                                        <input type="checkbox" name="category[]" value="{{ $category->slug }}" class="w-4 h-4 text-orange-500 rounded" {{ in_array($category->slug, (array) request('category', [])) ? 'checked' : '' }}>
                                        <span class="text-sm text-gray-600">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Rango de Precio</label>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="price" value="0-50" class="w-4 h-4 text-orange-500" {{ request('price') === '0-50' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">S/ 0 - S/ 50</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="price" value="50-100" class="w-4 h-4 text-orange-500" {{ request('price') === '50-100' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">S/ 50 - S/ 100</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="price" value="100-200" class="w-4 h-4 text-orange-500" {{ request('price') === '100-200' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">S/ 100 - S/ 200</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="price" value="200+" class="w-4 h-4 text-orange-500" {{ request('price') === '200+' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">Más de S/ 200</span>
                                </label>
                            </div>
                        </div>

                        <!-- Availability Filter -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Disponibilidad</label>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="availability[]" value="in-stock" class="w-4 h-4 text-orange-500 rounded" {{ in_array('in-stock', (array) request('availability', [])) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">En Stock</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="availability[]" value="pre-order" class="w-4 h-4 text-orange-500 rounded" {{ in_array('pre-order', (array) request('availability', [])) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-600">Pre-pedido</span>
                                </label>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <button type="submit" class="w-full btn-primary text-sm">Aplicar Filtros</button>
                            <a href="{{ route('productos') }}" class="w-full btn-secondary inline-block text-center text-sm">Limpiar Filtros</a>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="lg:col-span-3">
                <!-- Top Bar -->
                <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Productos</h2>
                        <p class="text-sm text-gray-600">Mostrando {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} de {{ $products->total() }} productos</p>
                    </div>
                    
                    <div class="flex gap-3 w-full sm:w-auto">
                        <select onchange="window.location.href = this.value;" class="input-field text-sm flex-1 sm:flex-none">
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'relevancia'])) }}" {{ request('sort') === 'relevancia' ? 'selected' : '' }}>Ordenar por: Relevancia</option>
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'popular'])) }}" {{ request('sort') === 'popular' ? 'selected' : '' }}>Más Popular</option>
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'precio-asc'])) }}" {{ request('sort') === 'precio-asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'precio-desc'])) }}" {{ request('sort') === 'precio-desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'nuevos'])) }}" {{ request('sort') === 'nuevos' ? 'selected' : '' }}>Más Nuevos</option>
                            <option value="{{ route('productos', array_merge(request()->except('sort'), ['sort' => 'rating'])) }}" {{ request('sort') === 'rating' ? 'selected' : '' }}>Mejor Calificados</option>
                        </select>
                        <button class="p-2 border border-gray-300 rounded-lg hover:border-orange-500" title="Ver como lista">
                            <i class="fas fa-list"></i>
                        </button>
                        <button class="p-2 border border-gray-300 rounded-lg border-orange-500 bg-orange-50" title="Ver como grilla">
                            <i class="fas fa-th"></i>
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @if($products->count() > 0)
                        @foreach($products as $product)
                            <div class="group overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-2xl cursor-pointer" onclick="selectProduct(event, '{{ route('producto.show', $product->id) }}', '{{ addslashes($product->title) }}')">
                                <div class="relative h-64 bg-gray-200 overflow-hidden">
                                    <img src="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" alt="{{ $product->title }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                    @if($product->discount_percent > 0)
                                        <div class="absolute top-3 right-3 bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                            -{{ $product->discount_percent }}%
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 space-y-3">
                                    <h3 class="font-bold text-gray-800 line-clamp-2 text-sm">{{ $product->title }}</h3>
                                    <p class="text-xs text-gray-600">{{ $product->author ?? 'RISITAS' }}</p>

                                    <div class="flex items-center space-x-1">
                                        @for($j = 0; $j < 5; $j++)
                                            <i class="fas fa-star {{ $j < floor($product->rating) ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                                        @endfor
                                        <span class="text-xs text-gray-600">({{ $product->views }} vistas)</span>
                                    </div>

                                    <div class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-orange-600' }} font-semibold">
                                        {{ $product->stock > 0 ? 'En Stock' : 'Sin stock' }}
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <span class="text-xl font-bold text-orange-500">S/ {{ number_format($product->price, 2) }}</span>
                                        @if($product->discount_percent > 0)
                                            <span class="text-xs text-gray-500 line-through">S/ {{ number_format($product->price / (1 - ($product->discount_percent / 100)), 2) }}</span>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('producto.show', $product->id) }}" onclick="event.stopPropagation();" class="flex-1 btn-view-premium text-sm text-center">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" data-add-to-cart data-product-id="{{ $product->id }}" data-price="{{ $product->price }}" data-title="{{ $product->title }}" data-image="{{ asset(($product->image && file_exists(public_path($product->image))) ? $product->image : 'images/no-image.svg') }}" class="flex-1 btn-cart-premium text-sm">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span data-cart-label>Agregar</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-span-1 lg:col-span-3 bg-white p-8 rounded-lg shadow-md text-center">
                            <h3 class="text-xl font-semibold text-gray-800">No se encontraron productos</h3>
                            <p class="text-gray-600 mt-2">Intenta ajustar tu búsqueda o filtrar por otra categoría.</p>
                        </div>
                    @endif
                </div>

                <!-- Pagination -->
                <div class="bg-white rounded-lg shadow-md p-4">
                    {{ $products->links() }}
                </div>
            </main>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function selectProduct(event, url, title) {
            if (event.target.closest('button, a')) {
                return;
            }

            event.preventDefault();
            window.showToast(`Producto seleccionado: ${title}`, 'info');
            setTimeout(() => {
                window.location.href = url;
            }, 650);
        }

        window.updateCartCount();
    </script>
@endsection

<!-- Navigation Bar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                @php
                    $logoPath = file_exists(public_path('images/logo-risitas.png')) ? asset('images/logo-risitas.png') : null;
                @endphp
                <a href="/" class="flex items-center space-x-3">
                    <div class="h-12 w-12 rounded-2xl bg-orange-500 flex items-center justify-center shadow-lg shadow-orange-500/20 overflow-hidden">
                        @if($logoPath)
                            <img src="{{ $logoPath }}" alt="Logo RISITAS" class="h-full w-full object-contain">
                        @else
                            <i class="fas fa-book text-white text-lg"></i>
                        @endif
                    </div>
                    <div class="hidden sm:flex flex-col leading-tight">
                        <span class="text-lg font-black text-gray-800">Librería</span>
                        <span class="text-sm text-orange-500 font-semibold">RISITAS</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-gray-700 hover:text-orange-500 transition">Inicio</a>
                <a href="/productos" class="text-gray-700 hover:text-orange-500 transition">Catálogo</a>
                <a href="/blog" class="text-gray-700 hover:text-orange-500 transition">Blog</a>
                <a href="/nosotros" class="text-gray-700 hover:text-orange-500 transition">Nosotros</a>
                <a href="/contacto" class="text-gray-700 hover:text-orange-500 transition">Contacto</a>
            </div>

            <!-- Right Side Icons -->
            <div class="flex items-center space-x-4">
                <!-- Search Icon -->
                <button class="text-gray-700 hover:text-orange-500 transition" onclick="toggleSearch()">
                    <i class="fas fa-search"></i>
                </button>

                <!-- Cart Icon -->
                <a href="/carrito" class="relative inline-flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-700 shadow-sm transition-all duration-300 hover:bg-orange-50 hover:text-orange-500 hover:shadow-md">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-orange-500 text-[10px] font-bold text-white shadow-lg" id="cart-count">0</span>
                </a>

                <!-- User Menu -->
                <div class="hidden sm:block">
                    @auth
                        <div class="relative">
                            <button onclick="toggleUserMenu()" class="flex items-center space-x-2 text-gray-700 hover:text-orange-500">
                                <i class="fas fa-user-circle text-lg"></i>
                                <span class="text-sm">{{ Auth::user()->name }}</span>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg">
                                <a href="/perfil" class="block px-4 py-2 text-gray-700 hover:bg-orange-50">Mi Perfil</a>
                                <a href="/mis-pedidos" class="block px-4 py-2 text-gray-700 hover:bg-orange-50">Mis Pedidos</a>
                                @if(auth()->check() && auth()->user()->is_admin)
                                    <a href="/admin" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 border-t">Panel Admin</a>
                                @endif
                                <form method="POST" action="/logout" class="block" id="logout-form">
                                    @csrf
                                    <button type="button" onclick="confirmLogout()" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-orange-50">Cerrar Sesión</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="text-gray-700 hover:text-orange-500 transition">Iniciar Sesión</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700 hover:text-orange-500" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="/" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Inicio</a>
                <a href="/productos" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Catálogo</a>
                <a href="/blog" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Blog</a>
                <a href="/nosotros" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Nosotros</a>
                <a href="/contacto" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Contacto</a>
                <div class="border-t border-gray-100 pt-2">
                    @auth
                        <a href="/perfil" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Mi Perfil</a>
                        <a href="/mis-pedidos" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Mis Pedidos</a>
                        @if(auth()->user()->is_admin)
                            <a href="/admin" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Panel Admin</a>
                        @endif
                        <form method="POST" action="/logout" id="logout-form">
                            @csrf
                            <button type="button" onclick="confirmLogout()" class="w-full text-left px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Cerrar Sesión</button>
                        </form>
                    @else
                        <a href="/login" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Iniciar Sesión</a>
                        <a href="/registro" class="block px-3 py-2 text-gray-700 hover:bg-orange-50 rounded">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar (Hidden by default) -->
    <div id="search-bar" class="hidden bg-gray-100 border-t border-gray-200 px-4 py-3">
        <form method="GET" action="/productos" class="flex gap-2">
            <input type="text" id="search-input" name="q" value="{{ request('q') }}" placeholder="Buscar libros, autores, categorías..." class="input-field flex-1">
            <button type="submit" class="btn-primary px-4">Buscar</button>
        </form>
    </div>
</nav>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }

    function toggleUserMenu() {
        const menu = document.getElementById('user-menu');
        menu.classList.toggle('hidden');
    }

    function toggleSearch() {
        const search = document.getElementById('search-bar');
        search.classList.toggle('hidden');
        if (!search.classList.contains('hidden')) {
            document.getElementById('search-input').focus();
        }
    }

    window.addEventListener('DOMContentLoaded', function () {
        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
    });
</script>

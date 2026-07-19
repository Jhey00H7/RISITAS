<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'RISITAS - Librería en Catac, Recuay. Venta de libros, material educativo y artículos de papelería.')">
    <meta name="keywords" content="@yield('meta_keywords', 'librería, libros, educativo, papelería, Catac, Recuay, Áncash')">
    <title>@yield('title', 'RISITAS - Librería')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS - Animate On Scroll -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <!-- SweetAlert2 - Notificaciones Mejoradas -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    <!-- GLightbox - Galería de Imágenes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/css/glightbox.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <style>
        :root {
            --color-primary: #F97316;
            --color-primary-dark: #EA580C;
            --color-secondary: #FFFFFF;
            --color-tertiary: #F3F4F6;
            --color-text: #1F2937;
            --color-text-light: #6B7280;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--color-text);
        }
        
        .btn-primary {
            @apply bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out;
        }
        
        .btn-secondary {
            @apply bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out;
        }
        
        .btn-outline {
            @apply border-2 border-orange-500 text-orange-500 hover:bg-orange-50 font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out;
        }
        
        .card {
            @apply bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300 ease-in-out;
        }
        
        .input-field {
            @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition;
        }

        .btn-view-premium {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.8rem 1rem;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            box-shadow: 0 10px 24px rgba(249, 115, 22, 0.25);
            transition: transform 180ms ease, box-shadow 180ms ease, filter 180ms ease;
        }

        .btn-view-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(249, 115, 22, 0.28);
            filter: brightness(1.03);
        }

        .btn-cart-premium {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.8rem 1rem;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            box-shadow: 0 12px 28px rgba(249, 115, 22, 0.28);
            transition: transform 180ms ease, box-shadow 180ms ease, filter 180ms ease;
        }

        .btn-cart-premium:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 16px 34px rgba(249, 115, 22, 0.32);
            filter: brightness(1.04);
        }

        .btn-cart-premium:active {
            transform: scale(0.98);
        }

        .btn-cart-premium.is-added {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            box-shadow: 0 12px 28px rgba(34, 197, 94, 0.22);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    @include('components.navbar')
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('components.footer')
    
    <!-- Scripts -->
    <!-- AOS Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <!-- GLightbox Script -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/js/glightbox.min.js"></script>
    <!-- Axios para AJAX -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- Custom App Script -->
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    
    <!-- Inicializar AOS -->
    <script>
        // AOS Initialization
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // GLightbox Initialization
        if (typeof GLightbox !== 'undefined') {
            const lightbox = GLightbox({
                selector: '.glightbox',
                openEffect: 'zoom',
                closeEffect: 'zoom',
                touchNavigation: true,
                loop: true,
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>

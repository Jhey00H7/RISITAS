<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- About -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book text-white"></i>
                    </div>
                    <h3 class="text-white text-lg font-bold">RISITAS</h3>
                </div>
                <p class="text-sm text-gray-400">
                    Librería dedicada a brindar productos educativos de calidad con servicio cercano y comprometido con la educación.
                </p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-bold mb-4">Links Rápidos</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/" class="text-gray-400 hover:text-orange-500 transition">Inicio</a></li>
                    <li><a href="/productos" class="text-gray-400 hover:text-orange-500 transition">Productos</a></li>
                    <li><a href="/blog" class="text-gray-400 hover:text-orange-500 transition">Blog</a></li>
                    <li><a href="/nosotros" class="text-gray-400 hover:text-orange-500 transition">Sobre Nosotros</a></li>
                    <li><a href="/contacto" class="text-gray-400 hover:text-orange-500 transition">Contacto</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h4 class="text-white font-bold mb-4">Categorías</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/productos?cat=escolares" class="text-gray-400 hover:text-orange-500 transition">Escolares</a></li>
                    <li><a href="/productos?cat=literatura" class="text-gray-400 hover:text-orange-500 transition">Literatura</a></li>
                    <li><a href="/productos?cat=infantiles" class="text-gray-400 hover:text-orange-500 transition">Infantiles</a></li>
                    <li><a href="/productos?cat=oficina" class="text-gray-400 hover:text-orange-500 transition">Artículos de Oficina</a></li>
                    <li><a href="/productos?cat=didactico" class="text-gray-400 hover:text-orange-500 transition">Material Didáctico</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-bold mb-4">Contacto</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start space-x-2">
                        <i class="fas fa-map-marker-alt text-orange-500 mt-1"></i>
                        <span>Av. Holanda S/N, Catac, Recuay, Áncash, Perú</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-phone text-orange-500"></i>
                        <a href="tel:+51" class="text-gray-400 hover:text-orange-500 transition">+51 XXX XXX XXX</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope text-orange-500"></i>
                        <a href="mailto:info@risitas.com" class="text-gray-400 hover:text-orange-500 transition">info@risitas.com</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fab fa-whatsapp text-orange-500"></i>
                        <a href="https://wa.me/51" class="text-gray-400 hover:text-orange-500 transition">WhatsApp</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-800 mt-8 pt-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-400">
                <div>
                    <p>&copy; 2024 RISITAS. Todos los derechos reservados.</p>
                </div>
                <div class="flex justify-center space-x-6">
                    <a href="/privacidad" class="hover:text-orange-500 transition">Política de Privacidad</a>
                    <a href="/terminos" class="hover:text-orange-500 transition">Términos de Uso</a>
                </div>
                <div class="text-right">
                    <p>Desarrollado con <i class="fas fa-heart text-orange-500"></i> para la educación</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" class="fixed bottom-8 right-8 bg-orange-500 text-white p-3 rounded-full shadow-lg hover:bg-orange-600 hidden transition z-40" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>
</footer>

<script>
    // Scroll to Top Button
    window.addEventListener('scroll', function() {
        const button = document.getElementById('scroll-to-top');
        if (window.scrollY > 300) {
            button.classList.remove('hidden');
        } else {
            button.classList.add('hidden');
        }
    });

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

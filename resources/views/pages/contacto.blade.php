@extends('layouts.app')

@section('title', 'Contacto - RISITAS')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Contacto</h1>
            <p class="text-orange-100">Estamos aquí para ayudarte. ¿Tienes alguna pregunta?</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <!-- Contact Information -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Address -->
                <div class="card p-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Ubicación</h3>
                    <p class="text-gray-600 text-sm">
                        Av. Holanda S/N<br>
                        Catac, Recuay<br>
                        Áncash, Perú
                    </p>
                    <a href="https://maps.google.com" target="_blank" class="text-orange-500 font-semibold text-sm mt-3 inline-block hover:text-orange-600">
                        <i class="fas fa-external-link-alt mr-1"></i> Ver en Mapa
                    </a>
                </div>

                <!-- Phone -->
                <div class="card p-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-phone text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Teléfono</h3>
                    <p class="text-gray-600 text-sm">Llamadas y WhatsApp</p>
                    <a href="tel:+51" class="text-orange-500 font-semibold text-lg mt-3 inline-block hover:text-orange-600">
                        +51 XXX XXX XXX
                    </a>
                </div>

                <!-- Email -->
                <div class="card p-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-envelope text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Email</h3>
                    <p class="text-gray-600 text-sm">Responderemos en 24 horas</p>
                    <a href="mailto:info@risitas.com" class="text-orange-500 font-semibold text-sm mt-3 inline-block hover:text-orange-600">
                        info@risitas.com
                    </a>
                </div>

                <!-- Hours -->
                <div class="card p-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-clock text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Horario</h3>
                    <p class="text-gray-600 text-sm">
                        Lun - Vie: 8:00 AM - 6:00 PM<br>
                        Sab: 8:00 AM - 2:00 PM<br>
                        Dom: Cerrado
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="card p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Envíanos un Mensaje</h2>
                    
                    <form id="contact-form" method="POST" action="/enviar-contacto" class="space-y-4">
                        @csrf

                        <!-- Name -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                                <input type="text" name="name" class="input-field" placeholder="Tu nombre" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" class="input-field" placeholder="tu@email.com" required>
                            </div>
                        </div>

                        <!-- Phone & Subject -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                                <input type="tel" name="phone" class="input-field" placeholder="+51 999 999 999">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Asunto</label>
                                <select name="subject" class="input-field" required>
                                    <option value="">Seleccionar asunto...</option>
                                    <option value="consulta">Consulta General</option>
                                    <option value="compra">Ayuda con Compra</option>
                                    <option value="devolucion">Devoluciones</option>
                                    <option value="sugerencia">Sugerencias</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mensaje</label>
                            <textarea name="message" rows="6" class="input-field" placeholder="Escribe tu mensaje aquí..." required></textarea>
                        </div>

                        <!-- Checkbox -->
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="terms" name="terms" class="w-4 h-4 text-orange-500 rounded" required>
                            <label for="terms" class="text-xs text-gray-600">
                                Acepto que RISITAS se comunique conmigo por correo o teléfono
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-primary w-full">
                            <i class="fas fa-paper-plane mr-2"></i> Enviar Mensaje
                        </button>

                        <p class="text-xs text-gray-600 text-center">
                            Responderemos tu mensaje en la mayor brevedad posible.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <section class="mb-16">
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Encuentra Nuestra Tienda</h2>
            <div class="rounded-lg overflow-hidden shadow-md" style="height: 400px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3862.7532842854346!2d-77.26634!3d-9.75838!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91a6cd3e47111111%3A0x1111111111111111!2sAv.%20Holanda%20S%2FN%2C%20Catac%2C%20Recuay%2C%20Ancash!5e0!3m2!1ses!2spe!4v1704000000000" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <!-- Social Media -->
        <section class="text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Síguenos en Redes Sociales</h2>
            <div class="flex justify-center gap-4">
                <a href="#" class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
                    <i class="fab fa-facebook-f text-xl"></i>
                </a>
                <a href="#" class="w-14 h-14 bg-pink-500 rounded-full flex items-center justify-center text-white hover:bg-pink-600 transition">
                    <i class="fab fa-instagram text-xl"></i>
                </a>
                <a href="#" class="w-14 h-14 bg-green-600 rounded-full flex items-center justify-center text-white hover:bg-green-700 transition">
                    <i class="fab fa-whatsapp text-xl"></i>
                </a>
                <a href="#" class="w-14 h-14 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('¡Gracias por tu mensaje! Nos pondremos en contacto pronto.');
            this.reset();
        });
    </script>
@endsection

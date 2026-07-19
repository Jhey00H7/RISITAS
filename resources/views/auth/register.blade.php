@extends('layouts.app')

@section('title', 'Registrarse - RISITAS')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md">
            <!-- Register Card -->
            <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
                <!-- Header -->
                <div class="bg-orange-500 text-white p-8 text-center">
                    <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-orange-500 text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold">RISITAS</h1>
                    <p class="text-orange-100 text-sm">Tu librería de confianza</p>
                </div>

                <!-- Form -->
                <div class="p-8 space-y-6">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-800">Crear Cuenta</h2>
                        <p class="text-gray-600 text-sm mt-2">Únete a nuestra comunidad de lectores</p>
                    </div>

                    <form method="POST" action="/registro" class="space-y-4">
                        @csrf

                        <!-- Full Name -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                                <input type="text" id="first_name" name="first_name" class="input-field" placeholder="Juan" required>
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">Apellido</label>
                                <input type="text" id="last_name" name="last_name" class="input-field" placeholder="Pérez" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="input-field" placeholder="tu@email.com" required>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                            <input type="tel" id="phone" name="phone" class="input-field" placeholder="+51 999 999 999">
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                            <input type="password" id="password" name="password" class="input-field" placeholder="••••••••" required>
                            <p class="text-xs text-gray-600 mt-1">Mínimo 8 caracteres, incluye mayúsculas, minúsculas y números</p>
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmar Contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="input-field" placeholder="••••••••" required>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="flex items-start space-x-2">
                            <input type="checkbox" id="terms" name="terms" class="w-4 h-4 text-orange-500 rounded mt-1" required>
                            <label for="terms" class="text-xs text-gray-600">
                                Acepto los <a href="/terminos" class="text-orange-500 font-semibold">términos y condiciones</a> y la <a href="/privacidad" class="text-orange-500 font-semibold">política de privacidad</a>
                            </label>
                        </div>

                        <!-- Newsletter Opt-in -->
                        <div class="flex items-start space-x-2">
                            <input type="checkbox" id="newsletter" name="newsletter" class="w-4 h-4 text-orange-500 rounded mt-1">
                            <label for="newsletter" class="text-xs text-gray-600">
                                Deseo recibir promociones y recomendaciones por correo electrónico
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full btn-primary">
                            <i class="fas fa-user-plus mr-2"></i> Crear Cuenta
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center gap-4">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-gray-500 text-xs">O</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <!-- Social Signup -->
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" class="flex items-center justify-center gap-2 p-2 border border-gray-300 rounded-lg hover:border-orange-500 transition">
                            <i class="fab fa-google text-red-500"></i>
                            <span class="text-xs font-semibold hidden sm:inline">Google</span>
                        </button>
                        <button type="button" class="flex items-center justify-center gap-2 p-2 border border-gray-300 rounded-lg hover:border-orange-500 transition">
                            <i class="fab fa-facebook text-blue-600"></i>
                            <span class="text-xs font-semibold hidden sm:inline">Facebook</span>
                        </button>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center pt-4 border-t border-gray-200">
                        <p class="text-gray-600 text-sm">
                            ¿Ya tienes cuenta? 
                            <a href="/login" class="text-orange-500 font-semibold hover:text-orange-600">Inicia sesión</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-8 text-center text-white text-sm">
                <p><i class="fas fa-lock mr-2"></i> Tu información está segura y protegida</p>
            </div>
        </div>
    </div>
@endsection

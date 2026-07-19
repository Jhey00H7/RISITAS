@extends('layouts.app')

@section('title', 'Iniciar Sesión - RISITAS')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md">
            <!-- Login Card -->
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
                        <h2 class="text-2xl font-bold text-gray-800">Iniciar Sesión</h2>
                        <p class="text-gray-600 text-sm mt-2">Accede a tu cuenta para continuar</p>
                    </div>

                    <form method="POST" action="/login" class="space-y-4">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="input-field" placeholder="tu@email.com" required>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                            <input type="password" id="password" name="password" class="input-field" placeholder="••••••••" required>
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 text-orange-500 rounded">
                                <span class="text-sm text-gray-600">Recuérdame</span>
                            </label>
                            <a href="/recuperar-contraseña" class="text-sm text-orange-500 hover:text-orange-600">¿Olvidaste tu contraseña?</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full btn-primary">
                            <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center gap-4">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-gray-500 text-xs">O</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <!-- Social Login -->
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

                    <!-- Sign Up Link -->
                    <div class="text-center pt-4 border-t border-gray-200">
                        <p class="text-gray-600 text-sm">
                            ¿No tienes cuenta? 
                            <a href="/registro" class="text-orange-500 font-semibold hover:text-orange-600">Regístrate aquí</a>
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

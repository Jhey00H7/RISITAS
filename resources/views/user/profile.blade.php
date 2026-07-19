@extends('layouts.app')

@section('title', 'Mi Perfil - RISITAS')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Mi Perfil</h1>
                <p class="text-gray-600 mb-8">Bienvenido, {{ auth()->user()->name }}. Aquí puedes ver los datos de tu cuenta y tus pedidos recientes.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Información de cuenta</h2>
                        <p><span class="font-semibold">Nombre:</span> {{ auth()->user()->name }}</p>
                        <p><span class="font-semibold">Correo:</span> {{ auth()->user()->email }}</p>
                        <p><span class="font-semibold">Rol:</span> {{ auth()->user()->is_admin ? 'Administrador' : 'Cliente' }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Acciones</h2>
                        <a href="{{ route('orders') }}" class="inline-block w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded">Ver mis pedidos</a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full text-center border border-orange-500 text-orange-500 hover:bg-orange-50 font-bold py-3 rounded">Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

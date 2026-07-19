@extends('layouts.app')

@section('title', 'Mi Perfil - RISITAS')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Mi Perfil</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <p class="text-sm text-gray-600">Nombre</p>
                <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->name }}</p>
            </div>
            <div class="space-y-3">
                <p class="text-sm text-gray-600">Correo electrónico</p>
                <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="text-xl font-bold text-gray-800 mb-3">Acciones</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('orders') }}" class="btn-primary text-center">Mis Pedidos</a>
                <a href="/" class="btn-secondary text-center">Volver al Inicio</a>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Agregar Usuario - Admin')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold mb-6">Agregar Usuario</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('admin.usuarios.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Nombre" class="input-field" required>
                <input type="email" name="email" placeholder="Correo" class="input-field" required>
            </div>
            <div class="mt-4">
                <button class="btn-primary">Crear Usuario</button>
            </div>
        </form>
    </div>
</div>
@endsection

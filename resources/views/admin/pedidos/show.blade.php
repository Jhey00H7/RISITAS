@extends('layouts.app')

@section('title', 'Pedido - Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pedido #{{ $order->order_number }}</h1>
            <p class="text-gray-600">Cliente: {{ $order->user->name ?? 'Usuario eliminado' }} • {{ $order->user->email ?? 'Sin correo' }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.pedidos.pdf', $order->id) }}" target="_blank" class="btn-primary inline-flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Descargar boleta / factura
            </a>
            <a href="{{ route('admin.pedidos.index') }}" class="btn-secondary">Volver a Pedidos</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Resumen</h2>
                <p class="text-sm text-gray-600 mt-2">Estado: <strong>{{ ucfirst($order->status) }}</strong></p>
                <p class="text-sm text-gray-600">Método de pago: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
                <p class="text-sm text-gray-600">Total: <strong>S/ {{ number_format($order->total, 2) }}</strong></p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-800">Dirección de envío</h2>
                <p class="text-sm text-gray-600 mt-2 whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>

            @if($order->notes)
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Notas</h2>
                    <p class="text-sm text-gray-600 mt-2">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Artículos</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex justify-between gap-4 border-b border-gray-200 pb-4">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $item->product->title ?? 'Producto eliminado' }}</p>
                            <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Precio unitario</p>
                            <p class="font-semibold text-gray-800">S/ {{ number_format($item->price, 2) }}</p>
                            <p class="text-sm text-gray-600 mt-2">Subtotal</p>
                            <p class="font-semibold text-gray-800">S/ {{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Actualizar Estado</h2>
        <form method="POST" action="{{ route('admin.pedidos.update', $order->id) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <select name="status" class="input-field">
                    @foreach(['pending' => 'Pendiente', 'paid' => 'Pagado', 'preparing' => 'En preparación', 'shipped' => 'Enviado', 'delivered' => 'Entregado', 'cancelled' => 'Cancelado'] as $key => $label)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Actualizar Estado</button>
            </div>
        </form>
    </div>
</div>
@endsection

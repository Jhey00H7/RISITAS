@extends('layouts.app')

@section('title', 'Detalle del Pedido - RISITAS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Pedido #{{ $order->order_number }}</h1>
            <p class="text-gray-600">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('order.pdf', $order->id) }}" target="_blank" class="btn-primary inline-flex items-center gap-2"><i class="fas fa-file-pdf"></i> Descargar comprobante</a>
            <a href="{{ route('orders') }}" class="btn-secondary">Volver a mis pedidos</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 space-y-4 border border-orange-100">
            <h2 class="text-lg font-semibold text-gray-800">Información del pedido</h2>
            <p class="text-sm text-gray-600">Estado: <strong>{{ ucfirst($order->status) }}</strong></p>
            <p class="text-sm text-gray-600">Total: <strong>S/ {{ number_format($order->total, 2) }}</strong></p>
            <p class="text-sm text-gray-600">Método de pago: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
            <p class="text-sm text-gray-600">Comprobante: <strong>{{ strtoupper($order->document_type ?? 'boleta') }}</strong></p>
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

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-orange-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Productos</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 border-b border-gray-200 pb-4">
                        <div class="flex-1"><p class="font-semibold text-gray-800">{{ $item->product->title ?? 'Producto eliminado' }}</p><p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p></div>
                        <div class="text-right"><p class="text-sm text-gray-600">Precio unitario</p><p class="font-semibold text-gray-800">S/ {{ number_format($item->price, 2) }}</p><p class="text-sm text-gray-600">Subtotal</p><p class="font-semibold text-gray-800">S/ {{ number_format($item->subtotal, 2) }}</p></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between text-sm text-gray-600"><span>Subtotal</span><span>S/ {{ number_format($order->subtotal, 2) }}</span></div>
                <div class="flex justify-between text-sm text-gray-600 mt-2"><span>IGV (18%)</span><span>S/ {{ number_format($order->tax, 2) }}</span></div>
                <div class="flex justify-between text-sm text-gray-600 mt-2"><span>Envío</span><span>S/ {{ number_format($order->shipping, 2) }}</span></div>
                <div class="flex justify-between text-lg font-bold text-gray-800 mt-4"><span>Total</span><span>S/ {{ number_format($order->total, 2) }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection

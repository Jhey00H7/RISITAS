@extends('layouts.app')

@section('title', 'Confirmación de compra - RISITAS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl border border-orange-100 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 px-8 py-10 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold backdrop-blur">
                            <i class="fas fa-check-circle"></i> Confirmación de compra
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold mt-4">¡Gracias por tu compra!</h1>
                        <p class="mt-3 text-orange-50 max-w-2xl">Tu pedido fue registrado correctamente. Te enviamos un resumen con los detalles de envío, pago y comprobante.</p>
                    </div>
                    <div class="bg-white/15 rounded-2xl px-6 py-5 backdrop-blur-sm min-w-[240px]">
                        <p class="text-sm uppercase tracking-[0.2em] text-orange-100">Pedido</p>
                        <p class="text-2xl font-bold mt-2">#{{ $order->order_number }}</p>
                        <p class="text-sm text-orange-100 mt-2">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-8 p-8 lg:p-10">
                <div class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-orange-500">Cliente</p>
                                <h2 class="text-xl font-bold text-gray-800">{{ $order->first_name }} {{ $order->last_name }}</h2>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Estado</p>
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-700">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>
                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <p class="font-semibold text-gray-700">Método de pago</p>
                                <p class="mt-1">{{ strtoupper($order->payment_method) }}</p>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700">Comprobante</p>
                                <p class="mt-1">{{ strtoupper($order->document_type ?? 'boleta') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Productos comprados</h3>
                            <span class="text-sm text-gray-500">{{ $order->items->count() }} artículos</span>
                        </div>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $item->product->title ?? 'Producto eliminado' }}</p>
                                        <p class="text-sm text-gray-500">Cantidad: {{ $item->quantity }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Subtotal</p>
                                        <p class="font-semibold text-gray-800">S/ {{ number_format($item->subtotal, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-orange-100 bg-orange-50 p-6">
                        <h3 class="text-lg font-bold text-gray-800">Resumen del pago</h3>
                        <div class="mt-4 space-y-3 text-sm text-gray-700">
                            <div class="flex justify-between"><span>Subtotal</span><span>S/ {{ number_format($order->subtotal, 2) }}</span></div>
                            <div class="flex justify-between"><span>IGV (18%)</span><span>S/ {{ number_format($order->tax, 2) }}</span></div>
                            <div class="flex justify-between"><span>Envío</span><span>S/ {{ number_format($order->shipping, 2) }}</span></div>
                            <div class="flex justify-between border-t border-orange-200 pt-3 mt-3 text-base font-bold text-gray-900"><span>Total</span><span>S/ {{ number_format($order->total, 2) }}</span></div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-800">Datos de envío</h3>
                        <p class="mt-3 text-sm text-gray-600 whitespace-pre-line">{{ $order->shipping_address }}</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/productos" class="btn-primary text-center">Seguir comprando</a>
                        <a href="/mis-pedidos" class="btn-secondary text-center">Ver mis pedidos</a>
                    </div>
                    <a href="{{ route('order.pdf', $order->id) }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-xl border border-orange-300 bg-white px-4 py-3 text-sm font-semibold text-orange-600 shadow-sm hover:bg-orange-50 transition">
                        <i class="fas fa-file-pdf"></i> Descargar comprobante PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        if (window.cartManager) {
            window.cartManager.clear();
        } else {
            localStorage.removeItem('cart');
        }
        window.updateCartCount?.();
        window.showToast?.('Tu pedido fue confirmado y el carrito quedó vacío.', 'success');
    </script>
@endsection

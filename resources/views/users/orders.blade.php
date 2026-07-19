@extends('layouts.app')

@section('title', 'Mis Pedidos - RISITAS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Mis pedidos</h1>
            <p class="text-gray-600">Consulta el estado de tus compras y descarga tus comprobantes.</p>
        </div>
        <a href="/productos" class="btn-primary inline-flex items-center gap-2"><i class="fas fa-bag-shopping"></i> Seguir comprando</a>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-orange-100">
        @if($orders->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Pedido</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Fecha</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Productos</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Total</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Estado</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Comprobante</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-4 px-4 font-semibold text-gray-800">#{{ $order->order_number }}</td>
                                <td class="py-4 px-4 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-4 px-4 text-gray-600">{{ $order->items_count ?? $order->items()->count() }}</td>
                                <td class="py-4 px-4 font-bold text-gray-800">S/ {{ number_format($order->total, 2) }}</td>
                                <td class="py-4 px-4"><span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">{{ ucfirst($order->status) }}</span></td>
                                <td class="py-4 px-4 text-gray-600">{{ strtoupper($order->document_type ?? 'boleta') }}</td>
                                <td class="py-4 px-4"><a href="{{ route('order.detail', $order->id) }}" class="text-orange-500 hover:text-orange-600 font-semibold">Ver detalle</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-6">{{ $orders->links() }}</div>
        @else
            <div class="p-12 text-center"><p class="text-gray-600">Aún no has realizado ningún pedido.</p><a href="/productos" class="btn-primary mt-6 inline-block">Ver productos</a></div>
        @endif
    </div>
</div>
@endsection

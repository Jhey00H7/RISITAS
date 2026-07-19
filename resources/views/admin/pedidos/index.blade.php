@extends('layouts.app')

@section('title', 'Pedidos - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold">Pedidos</h1>
            <p class="text-gray-600">Revisa los pedidos recientes y administra su estado.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Volver al Dashboard</a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($orders->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Pedido</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Cliente</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Monto</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Estado</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Fecha</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-4 font-semibold text-gray-800">#{{ $order->order_number }}</td>
                                <td class="px-4 py-4 text-gray-600">{{ $order->user->name ?? 'Usuario eliminado' }}</td>
                                <td class="px-4 py-4 font-semibold text-gray-800">S/ {{ number_format($order->total, 2) }}</td>
                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status === 'paid' ? 'bg-green-100 text-green-700' : ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($order->status === 'preparing' ? 'bg-blue-100 text-blue-700' : ($order->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700'))) }}">
                                        {{ match($order->status) { 'pending' => 'Pendiente', 'paid' => 'Pagado', 'preparing' => 'En preparación', 'shipped' => 'Enviado', 'delivered' => 'Entregado', 'cancelled' => 'Cancelado', default => ucfirst($order->status) } }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-4">
                                    <a href="{{ route('admin.pedidos.show', $order->id) }}" class="text-orange-500 hover:text-orange-600 font-semibold">Ver</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6">
                {{ $orders->links() }}
            </div>
        @else
            <div class="p-12 text-center text-gray-600">
                No se encontraron pedidos aún.
            </div>
        @endif
    </div>
</div>
@endsection

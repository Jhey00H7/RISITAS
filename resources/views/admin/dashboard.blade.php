@extends('layouts.app')

@section('title', 'Panel de Administración - RISITAS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header Mejorado -->
        <div class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white rounded-xl shadow-sm p-6 md:p-8">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Panel de Control</h1>
                    <p class="text-gray-600 flex items-center gap-2">
                        <i class="fas fa-calendar-alt text-orange-500"></i>
                        {{ now()->format('l, j \\de F \\de Y') }}
                    </p>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <x-btn href="{{ route('admin.productos.create') }}" 
                           variant="primary" 
                           icon="fa-plus"
                           size="lg">
                        Nuevo Producto
                    </x-btn>
                    <x-btn href="{{ route('admin.reports') }}" 
                           variant="outline" 
                           icon="fa-chart-line"
                           size="lg">
                        Reportes
                    </x-btn>
                </div>
            </div>
        </div>

        <!-- Tarjetas de Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            
            <!-- Ventas Totales -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border-l-4 border-orange-500">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Ventas Totales</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">S/ {{ number_format($salesTotal, 2) }}</p>
                            <p class="text-xs text-orange-600 mt-3">
                                <i class="fas fa-arrow-up mr-1"></i>Ingreso total
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-orange-500 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pedidos Totales -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border-l-4 border-blue-500">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Pedidos</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalOrders }}</p>
                            <p class="text-xs text-blue-600 mt-3">
                                <i class="fas fa-shopping-cart mr-1"></i>Total de transacciones
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-500 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Productos -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border-l-4 border-green-500">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Productos</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalProducts }}</p>
                            <p class="text-xs text-green-600 mt-3">
                                <i class="fas fa-boxes mr-1"></i>Artículos activos
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-boxes text-green-500 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clientes Totales -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border-l-4 border-purple-500">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Clientes</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalCustomers }}</p>
                            <p class="text-xs text-purple-600 mt-3">
                                <i class="fas fa-users mr-1"></i>Registrados
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-purple-500 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Gráficos y Acciones Rápidas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            
            <!-- Gráfico de Ventas -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Tendencia de Ventas</h2>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option>Últimos 7 días</option>
                        <option>Últimas 2 semanas</option>
                        <option>Último mes</option>
                    </select>
                </div>
                <canvas id="chartVentas" class="max-h-72"></canvas>
            </div>

            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Acciones Rápidas</h2>
                <div class="space-y-3">
                    <x-btn href="{{ route('admin.productos.index') }}" 
                           variant="ghost" 
                           class="w-full justify-start text-gray-700"
                           icon="fa-th">
                        Ver Productos
                    </x-btn>
                    <x-btn href="{{ route('admin.pedidos.index') }}" 
                           variant="ghost" 
                           class="w-full justify-start text-gray-700"
                           icon="fa-list">
                        Gestionar Pedidos
                    </x-btn>
                    <x-btn href="{{ route('admin.usuarios.index') }}" 
                           variant="ghost" 
                           class="w-full justify-start text-gray-700"
                           icon="fa-user-tie">
                        Gestionar Usuarios
                    </x-btn>
                    <x-btn href="{{ route('admin.categorias.index') }}" 
                           variant="ghost" 
                           class="w-full justify-start text-gray-700"
                           icon="fa-tags">
                        Categorías
                    </x-btn>
                </div>
            </div>
        </div>

        <!-- Pedidos Recientes -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Pedidos Recientes</h2>
                <x-btn href="{{ route('admin.pedidos.index') }}" 
                       variant="ghost" 
                       class="text-orange-500 hover:text-orange-600">
                    Ver todos <i class="fas fa-arrow-right ml-2"></i>
                </x-btn>
            </div>
            
            @if($recentOrders->count())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-100">
                                <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Pedido</th>
                                <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Cliente</th>
                                <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Total</th>
                                <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Estado</th>
                                <th class="text-left py-3 px-4 text-sm font-bold text-gray-700">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin.pedidos.show', $order->id) }}" class="text-orange-600 font-semibold hover:underline">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="font-medium text-gray-900">{{ $order->user->name ?? $order->first_name }}</p>
                                        <p class="text-xs text-gray-600">{{ $order->user->email ?? $order->email }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="font-bold text-gray-900">S/ {{ number_format($order->total, 2) }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <x-badge variant="secondary" size="sm">
                                            {{ $order->status ?? 'pendiente' }}
                                        </x-badge>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-600">No hay pedidos registrados aún</p>
                </div>
            @endif
        </div>

    </div>
</div>

<!-- Script para gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxVentas = document.getElementById('chartVentas');
    if (ctxVentas) {
        new Chart(ctxVentas, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sab', 'Dom'],
                datasets: [{
                    label: 'Ventas (S/)',
                    data: [1200, 1900, 3800, 3908, 4800, 3800, 4300],
                    fill: true,
                    borderColor: '#F97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    tension: 0.4,
                    pointBackgroundColor: '#F97316',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'S/ ' + value;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection

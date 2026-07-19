<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.pedidos.index', compact('orders'));
    }

    public function show(Order $pedido)
    {
        $order = $pedido->load('items.product', 'user');
        return view('admin.pedidos.show', compact('order'));
    }

    public function update(Request $request, Order $pedido)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,paid,preparing,shipped,delivered,cancelled',
        ]);

        $pedido->update([
            'status' => $data['status'],
        ]);

        return redirect()->back()->with('success', 'Estado del pedido actualizado.');
    }

    public function downloadInvoice(Order $pedido)
    {
        $order = $pedido->load('items.product', 'user');

        if (! class_exists(Pdf::class)) {
            return redirect()->back()->with('error', 'No es posible generar el PDF. Instala barryvdh/laravel-dompdf.');
        }

        $pdf = Pdf::loadView('pdf.order-invoice', compact('order'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("factura-{$order->order_number}.pdf");
    }
}

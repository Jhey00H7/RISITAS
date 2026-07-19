<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function profile()
    {
        return view('users.profile');
    }

    public function orders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('users.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('users.order-detail', compact('order'));
    }

    public function downloadInvoice($id)
    {
        $order = Order::with('items.product', 'user')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if (! class_exists(Pdf::class)) {
            return redirect()->back()->with('error', 'No es posible generar el PDF. Instala barryvdh/laravel-dompdf.');
        }

        $pdf = Pdf::loadView('pdf.order-invoice', compact('order'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("factura-{$order->order_number}.pdf");
    }
}

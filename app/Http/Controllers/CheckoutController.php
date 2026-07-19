<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('pages.checkout');
    }

    public function success(Order $order)
    {
        $order->load(['items.product', 'user']);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('pages.checkout-success', compact('order'));
    }

    public function process()
    {
        $data = request()->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'address' => 'required|string',
            'reference' => 'nullable|string|max:255',
            'shipping_method' => 'required|in:local,other-province',
            'payment_method' => 'required|in:card,transfer,cod,paypal,yape,plin',
            'document_type' => 'required|in:boleta,factura',
            'document_number' => 'nullable|required_if:document_type,boleta|string|max:20',
            'document_name' => 'required|string|max:150',
            'document_ruc' => 'nullable|required_if:document_type,factura|string|regex:/^\d{11}$/',
            'document_address' => 'nullable|required_if:document_type,factura|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'terms' => 'accepted',
            'cart' => 'required|string',
        ]);

        $cartItems = json_decode($data['cart'], true);
        if (!is_array($cartItems) || count($cartItems) === 0) {
            return back()->withErrors(['cart' => 'El carrito está vacío.'])->withInput();
        }

        $productIds = collect($cartItems)->pluck('id')->filter()->unique()->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        foreach ($cartItems as $item) {
            $productId = data_get($item, 'id');
            $quantity = max(1, intval(data_get($item, 'quantity', 1)));

            if (!$productId || !$products->has($productId)) {
                continue;
            }

            $product = $products->get($productId);
            if ($product->stock < $quantity) {
                return back()->withErrors(['cart' => 'No hay suficiente stock para ' . $product->title . '.'])->withInput();
            }

            $price = $product->price;
            $subtotal = round($price * $quantity, 2);

            $items[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
                'title' => $product->title,
            ];
        }

        if (count($items) === 0) {
            return back()->withErrors(['cart' => 'No hay productos válidos en el carrito.'])->withInput();
        }

        $subtotal = collect($items)->sum('subtotal');
        $tax = round($subtotal * 0.18, 2);
        $shipping = $data['shipping_method'] === 'other-province' ? 20.00 : 0.00;
        $discount = 0.00;
        $total = round($subtotal + $tax + $shipping - $discount, 2);

        $shippingAddress = trim(
            $data['address'] . "\n" .
            $data['department'] . ', ' . $data['province'] . ', ' . $data['district'] . "\n" .
            ($data['reference'] ?? '')
        );

        $order = DB::transaction(function () use ($data, $items, $subtotal, $tax, $shipping, $discount, $total, $shippingAddress) {
            $order = Order::create([
                'order_number' => strtoupper(Str::random(3)) . '-' . now()->format('YmdHis'),
                'user_id' => auth()->id(),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'department' => $data['department'],
                'province' => $data['province'],
                'district' => $data['district'],
                'reference' => $data['reference'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'discount' => $discount,
                'total' => $total,
                'status' => in_array($data['payment_method'], ['transfer', 'yape', 'plin'], true) ? 'pending' : 'paid',
                'payment_method' => $data['payment_method'],
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'] ?? null,
                'document_name' => $data['document_name'] ?? null,
                'document_ruc' => $data['document_ruc'] ?? null,
                'document_address' => $data['document_address'] ?? null,
                'shipping_address' => $shippingAddress,
                'notes' => $data['notes'] ?? null,
                'paid_at' => in_array($data['payment_method'], ['transfer', 'yape', 'plin'], true) ? null : now(),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });

        return redirect()->route('checkout.success', ['order' => $order->id]);
    }
}

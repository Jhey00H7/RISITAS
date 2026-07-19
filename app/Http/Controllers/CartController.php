<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|min:1',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::active()->find($data['product_id']);

        if (! $product) {
            $message = 'El producto no está disponible en este momento.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 404);
            }

            return back()->withErrors(['product_id' => $message]);
        }

        $cart = session()->get('cart', []);
        $productId = (int) $product->id;
        $quantity = (int) ($data['quantity'] ?? 1);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'title' => $product->title,
                'price' => (float) $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
            ];
        }

        $cart[$productId]['title'] = $product->title;
        $cart[$productId]['price'] = (float) $product->price;
        $cart[$productId]['image'] = $product->image;

        session(['cart' => $cart]);

        $payload = [
            'success' => true,
            'message' => 'Producto agregado al carrito',
            'cart_count' => collect($cart)->sum('quantity'),
            'cart' => $cart,
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($payload);
        }

        return redirect()->route('cart.index')->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);
        $productId = (int) $data['product_id'];

        if ($data['quantity'] <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId]['quantity'] = $data['quantity'];
        }

        session(['cart' => $cart]);

        $payload = [
            'success' => true,
            'message' => 'Carrito actualizado',
            'cart_count' => collect($cart)->sum('quantity'),
            'cart' => $cart,
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($payload);
        }

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        unset($cart[$data['product_id']]);
        session(['cart' => $cart]);

        $payload = [
            'success' => true,
            'message' => 'Producto eliminado del carrito',
            'cart_count' => collect($cart)->sum('quantity'),
            'cart' => $cart,
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($payload);
        }

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }
}

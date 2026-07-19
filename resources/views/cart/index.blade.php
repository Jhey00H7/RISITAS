@extends('layouts.app')

@section('title', 'Carrito de Compras - RISITAS')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-gray-600 hover:text-orange-500">Inicio</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <a href="/productos" class="text-gray-600 hover:text-orange-500">Productos</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800 font-semibold">Carrito</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Carrito de Compras</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div id="cart-items" class="space-y-0">
                        <div class="p-8 text-center text-gray-600" id="empty-cart">
                            <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i>
                            <p class="text-lg mb-4">Tu carrito está vacío</p>
                            <a href="/productos" class="btn-primary">Continuar Comprando</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <aside class="lg:col-span-1">
                <div class="card p-6 sticky top-20">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Resumen de Pedido</h2>

                    <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold text-gray-800" id="subtotal">S/ 0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Impuesto (IGV 18%):</span>
                            <span class="font-semibold text-gray-800" id="tax">S/ 0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Envío:</span>
                            <span class="font-semibold text-gray-800" id="shipping">S/ 0.00</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-200">
                        <span class="text-lg font-bold text-gray-800">Total:</span>
                        <span class="text-2xl font-bold text-orange-500" id="total">S/ 0.00</span>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Código de Promoción</label>
                        <div class="flex gap-2">
                            <input type="text" id="promo-code" placeholder="Ingresa tu código" class="input-field flex-1 text-sm">
                            <button class="btn-outline text-sm px-3 py-2">Aplicar</button>
                        </div>
                    </div>

                    <!-- Checkout Buttons -->
                    <div class="space-y-3">
                        <a href="/checkout" class="btn-primary w-full text-center">Continuar al Checkout</a>
                        <a href="/productos" class="btn-secondary w-full text-center">Seguir Comprando</a>
                    </div>

                    <!-- Payment Methods -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-xs text-gray-600 font-semibold mb-3">Métodos de Pago Disponibles:</p>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="p-2 bg-gray-100 rounded text-center">
                                <i class="fas fa-credit-card text-lg text-orange-500 mb-1"></i>
                                <p class="text-xs text-gray-600">Tarjeta</p>
                            </div>
                            <div class="p-2 bg-gray-100 rounded text-center">
                                <i class="fab fa-paypal text-lg text-blue-600 mb-1"></i>
                                <p class="text-xs text-gray-600">PayPal</p>
                            </div>
                            <div class="p-2 bg-gray-100 rounded text-center">
                                <i class="fas fa-university text-lg text-green-600 mb-1"></i>
                                <p class="text-xs text-gray-600">Transferencia</p>
                            </div>
                        </div>
                    </div>

                    <!-- Security Badge -->
                    <div class="mt-6 text-center">
                        <div class="inline-flex items-center gap-2 text-xs text-gray-600">
                            <i class="fas fa-lock text-orange-500"></i>
                            Compra Segura SSL Protegida
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <style>
        .cart-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 180ms ease;
        }

        .cart-item:hover {
            background-color: #fff7ed;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 0.9rem;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        }

        .cart-item-details {
            flex: 1;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: fit-content;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            padding: 0.2rem;
            background: #fff;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .quantity-control button {
            width: 2rem;
            height: 2rem;
            background: #fff7ed;
            border: none;
            cursor: pointer;
            font-weight: 700;
            color: #f97316;
            border-radius: 999px;
        }

        .quantity-control input {
            width: 2rem;
            text-align: center;
            border: none;
            background: white;
            font-weight: 600;
            color: #111827;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Initialize cart
        function initCart() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const emptyCart = document.getElementById('empty-cart');
            const cartItems = document.getElementById('cart-items');

            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="p-8 text-center text-gray-600"><i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i><p class="text-lg mb-4">Tu carrito está vacío</p><a href="/productos" class="btn-primary">Continuar Comprando</a></div>';
                return;
            }

            cartItems.innerHTML = '';

            if (window.updateCartCount) {
                window.updateCartCount();
            }

            cart.forEach((item, index) => {
                const itemHTML = `
                    <div class="cart-item">
                        <img src="${item.image || 'https://via.placeholder.com/100'}" alt="${item.title}" class="rounded-lg">
                        <div class="cart-item-details">
                            <h3 class="font-bold text-gray-800">${item.title}</h3>
                            <p class="text-sm text-gray-600">Precio por unidad: S/ ${Number(item.price).toFixed(2)}</p>
                            <p class="text-xs text-orange-600 mt-1">Cantidad: ${item.quantity} unidad(es) · Total: S/ ${(Number(item.price) * item.quantity).toFixed(2)}</p>
                        </div>
                        <div class="quantity-control">
                            <button type="button" onclick="updateQuantity(${index}, -1)">-</button>
                            <input type="number" value="${item.quantity}" readonly>
                            <button type="button" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">S/ ${(Number(item.price) * item.quantity).toFixed(2)}</p>
                            <button type="button" onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700 text-sm mt-2 font-semibold">Eliminar</button>
                        </div>
                    </div>
                `;
                cartItems.innerHTML += itemHTML;
            });

            updateSummary();
        }

        function updateQuantity(index, change) {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (!cart[index]) return;

            cart[index].quantity += change;

            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            initCart();
            if (window.updateCartCount) {
                window.updateCartCount();
            }
        }

        function removeFromCart(index) {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            initCart();
            if (window.updateCartCount) {
                window.updateCartCount();
            }
        }

        function updateSummary() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.18;
            const shipping = subtotal > 0 ? 0 : 0;
            const total = subtotal + tax + shipping;

            document.getElementById('subtotal').textContent = `S/ ${subtotal.toFixed(2)}`;
            document.getElementById('tax').textContent = `S/ ${tax.toFixed(2)}`;
            document.getElementById('shipping').textContent = `S/ ${shipping.toFixed(2)}`;
            document.getElementById('total').textContent = `S/ ${total.toFixed(2)}`;
        }

        // Initialize on page load
        window.addEventListener('load', initCart);
    </script>
@endsection

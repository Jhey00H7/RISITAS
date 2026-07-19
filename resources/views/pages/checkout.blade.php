@extends('layouts.app')

@section('title', 'Checkout - RISITAS')

@section('content')
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-gray-600 hover:text-orange-500">Inicio</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <a href="/carrito" class="text-gray-600 hover:text-orange-500">Carrito</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800 font-semibold">Checkout</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-12">
            <div class="flex flex-col md:flex-row gap-3 md:gap-0 md:justify-between items-center">
                @foreach(['Envío', 'Pago', 'Confirmación'] as $index => $step)
                    <div class="flex-1 w-full md:w-auto">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">{{ $index + 1 }}</div>
                            <div class="flex-1 h-1 bg-gray-300 mx-2 hidden md:block"></div>
                        </div>
                        <p class="text-xs text-center mt-2 font-semibold text-gray-700">{{ $step }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">
                        <p class="font-semibold">¡Listo!</p>
                        <p class="mt-1">{{ session('success') }}</p>
                    </div>
                @endif

                <form id="checkout-form" method="POST" action="/procesar-compra" class="space-y-8">
                    @csrf
                    <input type="hidden" name="cart" id="cart-input" value="">

                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100" data-step="1">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center"><i class="fas fa-truck"></i></div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Paso 1 · Envío</h2>
                                <p class="text-sm text-gray-600">Completa tus datos para recibir el pedido.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label><input type="text" name="first_name" value="{{ old('first_name') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Apellidos</label><input type="text" name="last_name" value="{{ old('last_name') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Correo electrónico</label><input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Celular</label><input type="tel" name="phone" value="{{ old('phone') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Departamento</label><input type="text" name="department" value="{{ old('department', 'Ancash') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Provincia</label><input type="text" name="province" value="{{ old('province', 'Recuay') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Distrito</label><input type="text" name="district" value="{{ old('district', 'Catac') }}" class="input-field" required></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Referencia</label><input type="text" name="reference" value="{{ old('reference') }}" class="input-field"></div>
                        </div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-2">Dirección</label><input type="text" name="address" value="{{ old('address') }}" class="input-field" placeholder="Calle, número, apto" required></div>
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="font-semibold text-gray-800 mb-4">Método de envío</h3>
                            <div class="space-y-3">
                                <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="shipping_method" value="local" class="w-4 h-4 text-orange-500" checked><div class="ml-3"><p class="font-semibold text-gray-800">Entrega local</p><p class="text-xs text-gray-600">Catac en 24 horas</p><p class="text-xs text-orange-500 font-bold">GRATIS</p></div></label>
                                <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="shipping_method" value="other-province" class="w-4 h-4 text-orange-500"><div class="ml-3"><p class="font-semibold text-gray-800">Otra provincia</p><p class="text-xs text-gray-600">3-5 días hábiles</p><p class="text-xs text-orange-500 font-bold">S/ 20.00</p></div></label>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100" data-step="2">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center"><i class="fas fa-wallet"></i></div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Paso 2 · Pago</h2>
                                <p class="text-sm text-gray-600">Elige tu comprobante y método de pago.</p>
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo de comprobante</label>
                            <select name="document_type" id="document_type" class="input-field" required>
                                <option value="boleta" {{ old('document_type', 'boleta') === 'boleta' ? 'selected' : '' }}>Boleta</option>
                                <option value="factura" {{ old('document_type') === 'factura' ? 'selected' : '' }}>Factura</option>
                            </select>
                        </div>
                        <div id="document-boleta" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label id="document-name-label" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label><input type="text" name="document_name" value="{{ old('document_name') }}" class="input-field"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">DNI</label><input type="text" name="document_number" value="{{ old('document_number') }}" class="input-field"></div>
                        </div>
                        <div id="document-factura" class="hidden space-y-4">
                            <div><label id="document-name-label-factura" class="block text-sm font-semibold text-gray-700 mb-2">Razón Social</label><input type="text" name="document_name" value="{{ old('document_name') }}" class="input-field"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">RUC</label><input type="text" name="document_ruc" value="{{ old('document_ruc') }}" class="input-field" maxlength="11"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-2">Dirección Fiscal</label><input type="text" name="document_address" value="{{ old('document_address') }}" class="input-field"></div>
                        </div>
                        <div class="mt-6 space-y-3">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="payment_method" value="transfer" class="w-4 h-4 text-orange-500" {{ old('payment_method', 'transfer') === 'transfer' ? 'checked' : '' }}><div class="ml-3 flex-1"><p class="font-semibold text-gray-800">Transferencia Bancaria</p><p class="text-xs text-gray-600">Depósito o transferencia</p></div><i class="fas fa-university text-green-600"></i></label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="payment_method" value="yape" class="w-4 h-4 text-orange-500"><div class="ml-3 flex-1"><p class="font-semibold text-gray-800">Yape</p><p class="text-xs text-gray-600">Pago instantáneo</p></div><i class="fas fa-mobile-screen-button text-orange-600"></i></label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="payment_method" value="plin" class="w-4 h-4 text-orange-500"><div class="ml-3 flex-1"><p class="font-semibold text-gray-800">Plin</p><p class="text-xs text-gray-600">Pago instantáneo</p></div><i class="fas fa-mobile"></i></label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="payment_method" value="cod" class="w-4 h-4 text-orange-500"><div class="ml-3 flex-1"><p class="font-semibold text-gray-800">Pago Contra Entrega</p><p class="text-xs text-gray-600">Paga al recibir</p></div><i class="fas fa-money-bill text-orange-600"></i></label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-orange-500 transition"><input type="radio" name="payment_method" value="card" class="w-4 h-4 text-orange-500"><div class="ml-3 flex-1"><p class="font-semibold text-gray-800">Tarjeta</p><p class="text-xs text-gray-600">Estructura preparada</p></div><i class="fas fa-credit-card text-blue-600"></i></label>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100" data-step="3">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center"><i class="fas fa-check"></i></div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Paso 3 · Confirmación</h2>
                                <p class="text-sm text-gray-600">Revisa y confirma tu compra.</p>
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Notas adicionales</label>
                            <textarea name="notes" rows="4" class="input-field" placeholder="¿Tienes algún comentario?"></textarea>
                        </div>
                        <div class="flex items-start space-x-2">
                            <input type="checkbox" id="terms" name="terms" class="w-4 h-4 text-orange-500 rounded mt-1" required {{ old('terms') ? 'checked' : '' }}>
                            <label for="terms" class="text-sm text-gray-600">Acepto los <a href="/terminos" class="text-orange-500 font-semibold">términos y condiciones</a>.</label>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="/carrito" class="flex-1 btn-secondary text-center">← Volver</a>
                        <button type="submit" class="flex-1 btn-primary">Confirmar compra</button>
                    </div>
                </form>
            </div>

            <aside class="lg:col-span-1">
                <div class="card p-6 sticky top-20">
                    <div class="mb-4"><p class="text-sm text-gray-600">RISITAS Librería</p><p class="text-sm font-semibold text-gray-800">RUC: 20600000000</p></div>
                    <div id="products-summary" class="space-y-3 mb-6 pb-6 border-b border-gray-200"></div>
                    <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal:</span><span class="font-semibold" id="summary-subtotal">S/ 0.00</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">IGV (18%):</span><span class="font-semibold" id="summary-tax">S/ 0.00</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Envío:</span><span class="font-semibold" id="summary-shipping">GRATIS</span></div>
                    </div>
                    <div class="flex justify-between items-center mb-6"><span class="text-lg font-bold text-gray-800">Total:</span><span class="text-2xl font-bold text-orange-500" id="summary-total">S/ 0.00</span></div>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 text-center"><i class="fas fa-lock text-orange-500 text-lg mb-2"></i><p class="text-xs text-gray-700"><strong>Compra Segura</strong><br>Protección SSL 256-bit</p></div>
                </div>
            </aside>
        </div>
    </div>

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-700">
                <p class="font-semibold">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc list-inside mt-2 text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <script>
        const form = document.getElementById('checkout-form');
        const documentType = document.getElementById('document_type');
        const boletaBlock = document.getElementById('document-boleta');
        const facturaBlock = document.getElementById('document-factura');

        form.addEventListener('submit', function (event) {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const requiredFields = ['first_name', 'last_name', 'email', 'phone', 'department', 'province', 'district', 'address'];
            const missing = requiredFields.filter(field => !String(form.elements[field]?.value || '').trim());

            if (!Array.isArray(cart) || cart.length === 0) {
                event.preventDefault();
                window.showToast?.('Tu carrito está vacío.', 'error');
                return;
            }

            if (missing.length > 0) {
                event.preventDefault();
                window.showToast?.('Completa los datos de envío para continuar.', 'error');
                return;
            }

            document.getElementById('cart-input').value = JSON.stringify(cart);

            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...';
            }
        });

        function toggleDocumentFields() {
            const type = documentType.value;
            boletaBlock.classList.toggle('hidden', type !== 'boleta');
            facturaBlock.classList.toggle('hidden', type !== 'factura');
            const nameLabel = document.getElementById('document-name-label');
            const facturaNameLabel = document.getElementById('document-name-label-factura');
            if (nameLabel && facturaNameLabel) {
                nameLabel.textContent = type === 'factura' ? 'Razón Social' : 'Nombre';
                facturaNameLabel.textContent = type === 'factura' ? 'Razón Social' : 'Nombre';
            }
        }

        documentType.addEventListener('change', toggleDocumentFields);
        document.querySelectorAll('input[name="shipping_method"]').forEach(input => input.addEventListener('change', updateSummary));

        function getShippingCost() {
            const selected = document.querySelector('input[name="shipping_method"]:checked');
            return selected && selected.value === 'other-province' ? 20.00 : 0.00;
        }

        function updateSummary() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const productsDiv = document.getElementById('products-summary');
            let subtotal = 0;
            let html = '';
            cart.forEach(item => { const total = item.price * item.quantity; subtotal += total; html += `<div class="flex justify-between text-sm"><div><p class="font-semibold text-gray-800">${item.title}</p><p class="text-xs text-gray-600">x ${item.quantity}</p></div><p class="font-semibold">S/ ${total.toFixed(2)}</p></div>`; });
            productsDiv.innerHTML = html;
            const tax = subtotal * 0.18;
            const shipping = getShippingCost();
            const total = subtotal + tax + shipping;
            document.getElementById('summary-subtotal').textContent = `S/ ${subtotal.toFixed(2)}`;
            document.getElementById('summary-tax').textContent = `S/ ${tax.toFixed(2)}`;
            document.getElementById('summary-shipping').textContent = shipping === 0 ? 'GRATIS' : `S/ ${shipping.toFixed(2)}`;
            document.getElementById('summary-total').textContent = `S/ ${total.toFixed(2)}`;
        }

        toggleDocumentFields();
        updateSummary();
        window.addEventListener('load', updateSummary);
    </script>
@endsection

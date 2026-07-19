<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 0; padding: 0; color: #222; }
        .container { width: 100%; padding: 24px; }
        .brand { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .brand h1 { font-size: 24px; margin: 0; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 14px; font-weight: bold; color: #444; margin-bottom: 8px; }
        .details, .summary { width: 100%; border-collapse: collapse; }
        .details td, .details th, .summary td, .summary th { padding: 8px; border: 1px solid #ddd; }
        .details th { background: #f3f3f3; text-align: left; }
        .products { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .products th, .products td { padding: 10px; border: 1px solid #ddd; }
        .products th { background: #f3f3f3; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .small { font-size: 12px; color: #555; }
        .invoice-number { font-size: 16px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand">
            <div>
                <h1>RISITAS</h1>
                <p class="small">Boleta / Factura de Pedido</p>
                <p class="small">RUC: 20600000000</p>
            </div>
            <div class="text-right">
                <p class="invoice-number">Pedido #{{ $order->order_number }}</p>
                <p class="small">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Datos del Cliente</div>
            <table class="details">
                <tr>
                    <th>Nombre</th>
                    <td>{{ $order->user->name ?? 'Cliente' }}</td>
                </tr>
                <tr>
                    <th>Correo</th>
                    <td>{{ $order->user->email ?? $order->user->email ?? '' }}</td>
                </tr>
                <tr>
                    <th>Estado</th>
                    <td>{{ ucfirst($order->status) }}</td>
                </tr>
                <tr>
                    <th>Forma de pago</th>
                    <td>{{ strtoupper($order->payment_method) }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Dirección de Envío</div>
            <table class="details">
                <tr>
                    <th>Dirección</th>
                    <td>{!! nl2br(e($order->shipping_address)) !!}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Productos</div>
            <table class="products">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio unitario</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->title ?? 'Producto eliminado' }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">S/ {{ number_format($item->price, 2) }}</td>
                            <td class="text-right">S/ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section" style="width: 40%; margin-left: auto;">
            <table class="summary">
                <tr>
                    <th>Subtotal</th>
                    <td class="text-right">S/ {{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <th>IGV (18%)</th>
                    <td class="text-right">S/ {{ number_format($order->tax, 2) }}</td>
                </tr>
                <tr>
                    <th>Envío</th>
                    <td class="text-right">S/ {{ number_format($order->shipping, 2) }}</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td class="text-right"><strong>S/ {{ number_format($order->total, 2) }}</strong></td>
                </tr>
            </table>
        </div>

        @if($order->notes)
            <div class="section">
                <div class="section-title">Notas</div>
                <p class="small">{{ $order->notes }}</p>
            </div>
        @endif
    </div>
</body>
</html>

<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    public function test_checkout_creates_order_and_reduces_stock(): void
    {
        $user = User::create([
            'name' => 'Cliente Test',
            'email' => 'cliente@example.com',
            'password' => Hash::make('password123'),
        ]);

        $product = Product::create([
            'title' => 'Libro de prueba',
            'slug' => 'libro-de-prueba',
            'description' => 'Producto de prueba',
            'price' => 50.00,
            'cost' => 30.00,
            'stock' => 10,
            'active' => true,
            'featured' => true,
        ]);

        $response = $this->actingAs($user)->post('/procesar-compra', [
            'first_name' => 'Ana',
            'last_name' => 'García',
            'email' => 'ana@example.com',
            'phone' => '987654321',
            'department' => 'Ancash',
            'province' => 'Recuay',
            'district' => 'Catac',
            'address' => 'Av. Principal 123',
            'reference' => 'Frente al mercado',
            'shipping_method' => 'local',
            'payment_method' => 'transfer',
            'document_type' => 'boleta',
            'document_number' => '12345678',
            'document_name' => 'Ana García',
            'terms' => 'on',
            'cart' => json_encode([
                ['id' => $product->id, 'quantity' => 2, 'price' => $product->price],
            ]),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'first_name' => 'Ana',
            'last_name' => 'García',
            'payment_method' => 'transfer',
        ]);
        $this->assertSame(8, $product->fresh()->stock);

        $followRedirect = $this->followRedirects($response);
        $followRedirect->assertSee('Confirmación de compra');
    }
}

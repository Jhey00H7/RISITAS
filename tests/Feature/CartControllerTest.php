<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartControllerTest extends TestCase
{
    public function test_add_to_cart_returns_json_for_ajax_requests(): void
    {
        $response = $this->withSession([])
            ->postJson('/carrito/agregar', [
                'product_id' => 42,
                'quantity' => 2,
            ], [
                'X-Requested-With' => 'XMLHttpRequest',
            ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'message',
            'cart_count',
            'cart',
        ]);

        $this->assertSame(2, session('cart.42.quantity'));
        $this->assertSame(2, $response->json('cart_count'));
    }
}

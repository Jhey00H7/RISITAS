<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');

        // Create an admin user
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => bcrypt('Password123!'),
            'is_admin' => true,
        ]);
    }

    public function test_admin_dashboard_accessible()
    {
        $admin = User::where('email', 'admin@test.local')->first();
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Panel de Administración');
    }

    public function test_admin_product_routes()
    {
        $admin = User::where('email', 'admin@test.local')->first();
        $this->actingAs($admin)
            ->get(route('admin.productos.index'))
            ->assertStatus(200);
    }

    public function test_admin_orders_and_reports()
    {
        $admin = User::where('email', 'admin@test.local')->first();
        $this->actingAs($admin)
            ->get(route('admin.pedidos.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get(route('admin.reports'))
            ->assertStatus(200);
    }
}

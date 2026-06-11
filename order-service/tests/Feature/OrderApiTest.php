<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock HTTP calls to other services
        Http::fake([
            // Auth Service Mock
            'http://127.0.0.1:8001/api/verify' => Http::response([
                'success' => true,
                'user' => [
                    'id' => 12,
                    'name' => 'John Doe',
                    'email' => 'john@example.com'
                ]
            ], 200),

            // Cart Service Mock
            'http://127.0.0.1:8002/api/cart' => function ($request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        'success' => true,
                        'data' => [
                            'items' => [
                                [
                                    'product_id' => 5,
                                    'product_name' => 'Premium Laptop',
                                    'price' => 15000000,
                                    'quantity' => 1,
                                    'subtotal' => 15000000
                                ]
                            ],
                            'grand_total' => 15000000
                        ]
                    ], 200);
                } elseif ($request->method() === 'DELETE') {
                    return Http::response([
                        'success' => true,
                        'message' => 'Cart cleared'
                    ], 200);
                }
                return Http::response([], 404);
            },

            // Product Service Mock: get product
            'http://127.0.0.1:8004/api/products/5' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 5,
                    'name' => 'Premium Laptop',
                    'slug' => 'premium-laptop',
                    'price' => 15000000,
                    'stock' => 10
                ]
            ], 200),

            // Product Service Mock: reduce stock
            'http://127.0.0.1:8004/api/products/validate-stock' => Http::response([
                'success' => true,
                'message' => 'Stock reduced'
            ], 200),
        ]);
    }

    /**
     * Test checkout succeeds.
     */
    public function test_checkout_succeeds()
    {
        $response = $this->postJson('/api/orders', [
            'shipping_address' => '123 Main St, Jakarta'
        ], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'invoice' => [
                    'order_id',
                    'order_number',
                    'user_id',
                    'shipping_address',
                    'items',
                    'total_price',
                    'status',
                    'created_at'
                ]
            ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => 12,
            'total_price' => 15000000,
            'status' => 'pending',
            'shipping_address' => '123 Main St, Jakarta'
        ]);

        $order = Order::first();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => 5,
            'product_name' => 'Premium Laptop',
            'price' => 15000000,
            'quantity' => 1
        ]);
    }

    /**
     * Test checkout fails with missing shipping address.
     */
    public function test_checkout_validation_fails()
    {
        $response = $this->postJson('/api/orders', [], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'errors' => ['shipping_address']
            ]);
    }
}

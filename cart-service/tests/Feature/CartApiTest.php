<?php

namespace Tests\Feature;

use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock HTTP calls to other services
        Http::fake([
            'http://127.0.0.1:8001/api/verify' => Http::response([
                'success' => true,
                'user' => [
                    'id' => 12,
                    'name' => 'Test User',
                    'email' => 'test@example.com'
                ]
            ], 200),
            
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

            'http://127.0.0.1:8004/api/products/99' => Http::response([
                'success' => false,
                'message' => 'Product not found'
            ], 404),
        ]);
    }

    /**
     * Test adding product to cart.
     */
    public function test_can_add_to_cart()
    {
        $response = $this->postJson('/api/cart', [
            'product_id' => 5,
            'quantity' => 2
        ], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang belanja',
            ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => 12,
            'product_id' => 5,
            'quantity' => 2
        ]);
    }

    /**
     * Test adding out of stock product to cart fails.
     */
    public function test_add_to_cart_out_of_stock_fails()
    {
        $response = $this->postJson('/api/cart', [
            'product_id' => 5,
            'quantity' => 15
        ], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Tersedia: 10'
            ]);
    }

    /**
     * Test retrieving cart items.
     */
    public function test_can_get_cart()
    {
        CartItem::create([
            'user_id' => 12,
            'product_id' => 5,
            'quantity' => 3
        ]);

        $response = $this->getJson('/api/cart', [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'items' => [
                        [
                            'product_id' => 5,
                            'product_name' => 'Premium Laptop',
                            'price' => 15000000,
                            'quantity' => 3,
                            'subtotal' => 45000000
                        ]
                    ],
                    'grand_total' => 45000000
                ]
            ]);
    }

    /**
     * Test updating product quantity in cart.
     */
    public function test_can_update_cart_quantity()
    {
        CartItem::create([
            'user_id' => 12,
            'product_id' => 5,
            'quantity' => 1
        ]);

        $response = $this->putJson('/api/cart/5', [
            'quantity' => 4
        ], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(200);
        $this->assertEquals(4, CartItem::first()->quantity);
    }

    /**
     * Test removing product from cart.
     */
    public function test_can_remove_from_cart()
    {
        CartItem::create([
            'user_id' => 12,
            'product_id' => 5,
            'quantity' => 1
        ]);

        $response = $this->deleteJson('/api/cart/5', [], [
            'Authorization' => 'Bearer fake-jwt-token'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('cart_items', [
            'user_id' => 12,
            'product_id' => 5
        ]);
    }
}

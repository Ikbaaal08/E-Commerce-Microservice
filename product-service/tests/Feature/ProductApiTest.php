<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test CRUD Category.
     */
    public function test_category_crud()
    {
        // 1. Create
        $response = $this->postJson('/api/categories', [
            'name' => 'Electronics',
        ]);
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Electronics',
                    'slug' => 'electronics',
                ]
            ]);

        $category = Category::first();

        // 2. Read List
        $response = $this->getJson('/api/categories');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // 3. Update
        $response = $this->putJson('/api/categories/' . $category->id, [
            'name' => 'Gadgets',
        ]);
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Gadgets',
                    'slug' => 'gadgets',
                ]
            ]);

        // 4. Delete
        $response = $this->deleteJson('/api/categories/' . $category->id);
        $response->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /**
     * Test CRUD Product.
     */
    public function test_product_crud()
    {
        $category = Category::create([
            'name' => 'Books',
            'slug' => 'books'
        ]);

        // 1. Create
        $response = $this->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'Laravel Guide',
            'price' => 150000,
            'stock' => 10,
            'description' => 'A guide to Laravel 12'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Laravel Guide',
                    'slug' => 'laravel-guide',
                    'price' => 150000,
                    'stock' => 10,
                ]
            ]);

        $product = Product::first();

        // 2. Read List
        $response = $this->getJson('/api/products');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'meta'
            ]);

        // 3. Show detail
        $response = $this->getJson('/api/products/' . $product->id);
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                ]
            ]);

        // 4. Update
        $response = $this->putJson('/api/products/' . $product->id, [
            'price' => 175000,
            'stock' => 5
        ]);
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'price' => 175000,
                    'stock' => 5,
                ]
            ]);

        // 5. Delete
        $response = $this->deleteJson('/api/products/' . $product->id);
        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /**
     * Test Stock Validation and Reduction.
     */
    public function test_stock_validation_and_reduction()
    {
        $category = Category::create(['name' => 'Test', 'slug' => 'test']);
        $product1 = Product::create([
            'category_id' => $category->id,
            'name' => 'Product 1',
            'slug' => 'product-1',
            'price' => 10000,
            'stock' => 10
        ]);
        $product2 = Product::create([
            'category_id' => $category->id,
            'name' => 'Product 2',
            'slug' => 'product-2',
            'price' => 20000,
            'stock' => 5
        ]);

        // 1. Success reduction
        $response = $this->postJson('/api/products/validate-stock', [
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 2],
                ['product_id' => $product2->id, 'quantity' => 3],
            ]
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(8, $product1->fresh()->stock);
        $this->assertEquals(2, $product2->fresh()->stock);

        // 2. Failure due to out of stock
        $response = $this->postJson('/api/products/validate-stock', [
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 10], // exceeds 8
            ]
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
            ]);

        // Stock should remain 8
        $this->assertEquals(8, $product1->fresh()->stock);
    }
}

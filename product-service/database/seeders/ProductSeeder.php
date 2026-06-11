<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['name' => 'Electronics'],
            ['slug' => Str::slug('Electronics')]
        );

        $products = [
            ['name' => 'Samsung Galaxy S24', 'description' => 'Latest Samsung flagship with powerful performance and excellent camera.', 'price' => 999.99, 'stock' => 50],
            ['name' => 'Apple iPhone 15 Pro', 'description' => 'High-end iPhone with improved camera system and performance.', 'price' => 1199.00, 'stock' => 40],
            ['name' => 'Sony WH-1000XM5 Headphones', 'description' => 'Industry-leading noise cancellation and premium audio quality.', 'price' => 349.99, 'stock' => 120],
            ['name' => 'Apple MacBook Air M2', 'description' => 'Thin and light laptop with Apple M2 chip for great battery life and performance.', 'price' => 1299.00, 'stock' => 30],
            ['name' => 'Dell XPS 13', 'description' => 'Compact Windows laptop with high-resolution display and slim bezels.', 'price' => 1099.00, 'stock' => 25],
            ['name' => 'Samsung QLED 55 TV', 'description' => '55-inch QLED TV with vivid colors and smart features.', 'price' => 699.00, 'stock' => 15],
            ['name' => 'Nintendo Switch OLED', 'description' => 'Portable and home-console hybrid with vibrant OLED screen.', 'price' => 349.99, 'stock' => 80],
            ['name' => 'GoPro HERO11', 'description' => 'Action camera with advanced stabilization and high-resolution recording.', 'price' => 399.99, 'stock' => 60],
            ['name' => 'Amazon Echo (4th Gen)', 'description' => 'Smart speaker with Alexa for home automation and music.', 'price' => 99.99, 'stock' => 200],
            ['name' => 'Fitbit Versa 4', 'description' => 'Fitness smartwatch with health tracking and long battery life.', 'price' => 199.95, 'stock' => 90],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $p['name'],
                    'slug' => $slug,
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'image_url' => 'https://via.placeholder.com/600x400?text=' . urlencode($p['name']),
                ]
            );
        }
    }
}

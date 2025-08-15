<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'High-performance laptop with 16GB RAM',
                'price' => 999.99,
                'quantity' => 10
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Latest model with 5G connectivity',
                'price' => 699.99,
                'quantity' => 25
            ],
            [
                'name' => 'Headphones',
                'description' => 'Wireless noise-canceling headphones',
                'price' => 199.99,
                'quantity' => 50
            ],
            [
                'name' => 'Keyboard',
                'description' => 'Mechanical gaming keyboard with RGB',
                'price' => 79.99,
                'quantity' => 30
            ],
            [
                'name' => 'Monitor',
                'description' => '27-inch 4K display',
                'price' => 399.99,
                'quantity' => 15
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
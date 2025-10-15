<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'ASUS ROG Strix G15',
                'description' => 'Laptop gaming dengan processor AMD Ryzen 9 dan RTX 3070',
                'price' => 25000000,
                'stock' => 10
            ],
            [
                'name' => 'Lenovo ThinkPad X1 Carbon',
                'description' => 'Laptop bisnis premium dengan layar 14 inch dan Intel Core i7',
                'price' => 28000000,
                'stock' => 5
            ],
            [
                'name' => 'MacBook Pro 14 M3',
                'description' => 'Laptop Apple dengan chip M3 Pro, 16GB RAM, 512GB SSD',
                'price' => 35000000,
                'stock' => 8
            ],
            [
                'name' => 'Dell XPS 13',
                'description' => 'Laptop ultrabook dengan layar InfinityEdge dan Intel Core i5',
                'price' => 18000000,
                'stock' => 15
            ],
            [
                'name' => 'HP Pavilion Gaming',
                'description' => 'Laptop gaming terjangkau dengan GTX 1650 dan Intel Core i5',
                'price' => 12000000,
                'stock' => 20
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

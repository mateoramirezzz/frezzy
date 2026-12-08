<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Hielo en cubos',
                'description' => 'Ideal para bebidas, eventos y uso diario.',
                'price' => 15,
                'unit' => 'bolsa de 3 kg',
                'image' => '🧊',
            ],
            [
                'name' => 'Hielo triturado',
                'description' => 'Perfecto para conservar productos y preparar bebidas.',
                'price' => 18,
                'unit' => 'bolsa de 3 kg',
                'image' => '❄️',
            ],
            [
                'name' => 'Hielo premium',
                'description' => 'Cubos cristalinos para restaurantes y celebraciones.',
                'price' => 25,
                'unit' => 'bolsa de 5 kg',
                'image' => '💎',
            ],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(['name' => $product['name']], $product);
        }
    }
}

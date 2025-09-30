<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Faker\Factory as Faker;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        
        // Generate 10,000+ products
        $products = [];
        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports', 'Toys', 'Beauty', 'Automotive'];
        $brands = ['Brand A', 'Brand B', 'Brand C', 'Brand D', 'Brand E', 'Brand F', 'Brand G', 'Brand H'];
        
        for ($i = 1; $i <= 10000; $i++) {
            $products[] = [
                'sku' => 'SKU-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'name' => $faker->words(3, true),
                'description' => $faker->sentence(10),
                'price' => $faker->randomFloat(2, 5, 1000),
                'stock_quantity' => $faker->numberBetween(0, 1000),
                'category' => $faker->randomElement($categories),
                'brand' => $faker->randomElement($brands),
                'is_active' => $faker->boolean(90), // 90% active
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Insert in chunks to avoid memory issues
        $chunks = array_chunk($products, 1000);
        foreach ($chunks as $chunk) {
            Product::insert($chunk);
        }
        
        $this->command->info('Generated 10,000 mock products');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = [
            ['Aurora Petal', 'floral'],
            ['Melati Senja', 'floral'],
            ['Kayu Cendana', 'woody'],
            ['Rimba Pagi', 'woody'],
            ['Jeruk Kasturi', 'citrus'],
            ['Lemon Sereh', 'citrus'],
            ['Amber Senja', 'musk_amber'],
            ['Musk Pasir', 'musk_amber'],
        ];
        $sizes = [30 => [59000, 90], 50 => [89000, 140], 100 => [149000, 260]]; // [harga, berat gram]

        foreach ($catalog as $i => [$name, $family]) {
            $product = Product::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Parfum lokal beraroma {$name}.",
                'aroma_family' => $family,
            ]);
            foreach ($sizes as $ml => [$price, $weight]) {
                $product->variants()->create([
                    'sku' => 'AL-' . ($i + 1) . '-' . $ml,
                    'size_ml' => $ml,
                    'price' => $price,
                    'stock' => 25,
                    'weight_gram' => $weight,
                ]);
            }
        }
    }
}

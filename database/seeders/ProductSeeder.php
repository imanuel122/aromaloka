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
        $aromas = [
            ['Melati Senja', 'floral'],
            ['Kayu Cendana', 'woody'],
            ['Embun Pagi', 'fresh'],
            ['Vanila Nusantara', 'gourmand'],
            ['Teh Hijau', 'fresh'],
        ];
        $sizes = [30 => [49000, 90], 50 => [79000, 140], 100 => [129000, 260]]; // [harga, berat gram]

        foreach ($aromas as $i => [$name, $family]) {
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

<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kategori, deskripsi, top note, middle note, base note]
        $catalog = [
            [
                'Aurora Petal',
                'floral',
                'Aroma bunga segar dengan sentuhan lembut, cocok dipakai setiap hari untuk aktivitas kantor maupun santai.',
                'Bergamot, mawar segar',
                'Melati, peony',
                'Musk lembut, vanila'
            ],
            [
                'Melati Senja',
                'floral',
                'Melati hangat yang menenangkan, pas untuk menutup hari.',
                'Mandarin, pir',
                'Melati sambac, ylang-ylang',
                'Kayu cendana, musk'
            ],
            [
                'Kayu Cendana',
                'woody',
                'Hangat dan berkarakter, aroma kayu elegan untuk acara santai maupun formal.',
                'Kapulaga, jahe',
                'Cendana, cedar',
                'Amber kayu, vetiver'
            ],
            [
                'Rimba Pagi',
                'woody',
                'Segar seperti udara hutan selepas hujan.',
                'Daun hijau, pinus',
                'Cedar, lumut',
                'Patchouli, oakmoss'
            ],
            [
                'Jeruk Kasturi',
                'citrus',
                'Segar dan ceria, aroma jeruk kasturi yang menyemangati aktivitas pagi.',
                'Jeruk kasturi, lemon',
                'Neroli, daun mint',
                'Musk putih, kayu ringan'
            ],
            [
                'Lemon Sereh',
                'citrus',
                'Lemon dan sereh yang bersih dan menyegarkan sepanjang hari.',
                'Lemon, sereh',
                'Daun jeruk, teh hijau',
                'Musk bersih, cedar'
            ],
            [
                'Amber Senja',
                'musk_amber',
                'Hangat dan lembut, amber manis untuk suasana sore hingga malam.',
                'Jahe, kayu manis',
                'Amber, kemenyan',
                'Vanila, musk'
            ],
            [
                'Musk Pasir',
                'musk_amber',
                'Musk lembut yang bersih, seperti aroma kulit selepas mandi.',
                'Bergamot, pir',
                'Musk putih, iris',
                'Amber, kayu cendana'
            ],
        ];

        // ukuran ml => [harga, berat gram]
        $sizes = [30 => [59000, 90], 50 => [89000, 140], 100 => [149000, 260]];

        foreach ($catalog as $i => [$name, $family, $description, $top, $middle, $base]) {
            $product = Product::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'aroma_family' => $family,
                'top_notes' => $top,
                'middle_notes' => $middle,
                'base_notes' => $base,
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

<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Str;

class AromaNotes
{
    /** Penjelasan umum tiap tahap aroma. */
    public const ROLES = [
        'top' => [
            'label' => 'Top Note',
            'title' => 'Kesan pertama',
            'desc' => 'Aroma yang tercium paling awal saat parfum disemprot. Bahannya ringan dan cepat menguap, jadi biasanya terasa segar dan cerah. Tugasnya memberi sapaan yang menarik sebelum aroma utama muncul.',
            'duration' => '± 5–30 menit',
            'bar' => 25,
        ],
        'middle' => [
            'label' => 'Middle Note',
            'title' => 'Inti aroma',
            'desc' => 'Muncul saat top note mulai memudar dan menjadi karakter utama parfum. Biasanya lebih bulat dan hangat, serta menjembatani kesan pertama dengan jejak akhirnya.',
            'duration' => '± 1–3 jam',
            'bar' => 60,
        ],
        'base' => [
            'label' => 'Base Note',
            'title' => 'Jejak yang bertahan',
            'desc' => 'Fondasi parfum yang muncul belakangan dan bertahan paling lama. Bahannya lebih berat sehingga terasa hangat dan dalam, dan membuat aroma menempel di kulit atau pakaian.',
            'duration' => '± 3–8 jam atau lebih',
            'bar' => 100,
        ],
    ];

    /** Kamus bahan (kunci memakai huruf kecil). Tambahkan bahan baru di sini. */
    public const INGREDIENTS = [
        'bergamot' => 'Jeruk segar dengan sedikit sentuhan bunga. Memberi kesan cerah dan bersih di semprotan pertama.',
        'mawar segar' => 'Mawar yang lembut dan berembun. Menambah sentuhan floral yang romantis tanpa terasa berat.',
        'melati' => 'Bunga manis yang pekat dan elegan. Menjadi jantung aroma floral yang hangat dan feminin.',
        'melati sambac' => 'Melati yang lebih pekat dan manis. Memberi karakter floral yang kaya dan menenangkan.',
        'peony' => 'Bunga yang ringan, segar, dan sedikit berair. Membuat floral terasa lembut dan ceria.',
        'ylang-ylang' => 'Bunga tropis yang creamy dan sedikit manis. Menambah kesan lembut dan sensual.',
        'iris' => 'Bunga bertekstur powdery yang lembut dan elegan. Memberi kesan mewah yang halus.',
        'neroli' => 'Bunga jeruk yang segar, bersih, dan sedikit manis. Menjembatani kesan citrus ke floral.',

        'mandarin' => 'Jeruk manis yang juicy dan lebih lembut dari lemon. Memberi pembuka yang ceria dan ramah.',
        'jeruk kasturi' => 'Jeruk kecil yang segar dan sedikit asam. Memberi kesan ceria dengan nuansa lokal.',
        'lemon' => 'Segar, tajam, dan bersih. Membangunkan indra di semprotan pertama.',
        'daun jeruk' => 'Hijau, segar, dan sedikit pahit. Memberi nuansa tropis yang bersih.',
        'pir' => 'Buah manis yang juicy dan segar. Memberi sentuhan ceria dan lembut di awal.',

        'daun hijau' => 'Aroma daun yang baru diremas. Memberi kesan segar, hijau, dan alami.',
        'daun mint' => 'Dingin, segar, dan herbal. Memberi sensasi sejuk yang menyegarkan.',
        'sereh' => 'Segar, lemony, dan sedikit herbal. Memberi nuansa khas Nusantara yang menyegarkan.',
        'teh hijau' => 'Tenang, bersih, dan sedikit herbal. Memberi kesan menyegarkan yang kalem.',
        'pinus' => 'Segar dan sedikit tajam seperti udara hutan. Memberi kesan sejuk dan menyegarkan.',
        'lumut' => 'Lembap dan earthy seperti lumut di hutan. Memberi kesan teduh dan alami.',

        'kapulaga' => 'Rempah yang segar, hangat, dan sedikit manis. Memberi pembuka yang berkarakter.',
        'jahe' => 'Rempah segar yang hangat dan sedikit pedas. Memberi energi dan kesan "menggigit" di awal.',
        'kayu manis' => 'Rempah manis-pedas yang hangat. Memberi kesan nyaman dan akrab.',

        'cedar' => 'Kayu kering yang bersih dan tegas. Memberi struktur dan kesan tenang pada aroma.',
        'kayu cendana' => 'Kayu yang creamy, halus, dan hangat. Memberi dasar yang lembut dan bertahan lama.',
        'cendana' => 'Kayu yang creamy, halus, dan hangat. Memberi dasar yang lembut dan bertahan lama.',
        'kayu ringan' => 'Kayu yang lembut dan tidak berat. Memberi dasar halus tanpa terasa tebal.',
        'vetiver' => 'Akar wangi yang earthy dan sedikit berasap. Memberi kesan alami, kering, dan tegas.',
        'patchouli' => 'Earthy, manis-gelap, dan dalam. Memberi bobot dan karakter yang kuat.',
        'oakmoss' => 'Lumut pohon ek yang earthy dan teduh. Sering menjadi dasar yang bertahan lama.',

        'amber' => 'Hangat, manis, dan sedikit seperti resin. Memberi kedalaman dan kesan mewah.',
        'amber kayu' => 'Amber yang hangat berpadu kayu. Memberi kedalaman dan kesan mewah yang bertahan.',
        'kemenyan' => 'Getah wangi yang manis dan sedikit berasap. Memberi kesan hangat dan menenangkan.',
        'vanila' => 'Manis, creamy, dan hangat. Memberi kesan nyaman yang membuat aroma terasa lebih lembut.',

        'musk' => 'Aroma bersih dan lembut seperti kulit. Membantu aroma lain menempel lebih lama.',
        'musk lembut' => 'Aroma bersih seperti kulit yang lembut. Membulatkan aroma lain dan membantunya menempel lebih lama.',
        'musk putih' => 'Musk versi paling bersih, seperti pakaian yang baru dicuci. Memberi kesan lembut dan menenangkan.',
        'musk bersih' => 'Musk yang segar dan bersih. Memberi dasar yang halus dan membuat aroma terasa rapi.',
    ];

    public static function describe(string $ingredient): ?string
    {
        return self::INGREDIENTS[Str::lower(trim($ingredient))] ?? null;
    }

    /**
     * Menyusun data kartu Top, Middle, dan Base note untuk sebuah produk.
     * Tahap yang catatannya kosong dilewati.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function groups(Product $product): array
    {
        $groups = [];

        foreach ([['top', 'top_notes'], ['middle', 'middle_notes'], ['base', 'base_notes']] as [$key, $column]) {
            $names = collect(explode(',', (string) $product->{$column}))
                ->map(fn($name) => trim($name))
                ->filter()
                ->values();

            if ($names->isEmpty()) {
                continue;
            }

            $groups[] = self::ROLES[$key] + [
                'key' => $key,
                'items' => $names->map(fn($name) => [
                    'name' => Str::ucfirst($name),
                    'desc' => self::describe($name),
                ])->all(),
            ];
        }

        return $groups;
    }
}

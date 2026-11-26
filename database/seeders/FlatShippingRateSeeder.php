<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FlatShippingRate;

class FlatShippingRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            12000 => ['DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur'],
            20000 => [
                'Aceh',
                'Sumatera Utara',
                'Sumatera Barat',
                'Riau',
                'Kepulauan Riau',
                'Jambi',
                'Sumatera Selatan',
                'Kepulauan Bangka Belitung',
                'Bengkulu',
                'Lampung'
            ],
            25000 => ['Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur'],
            28000 => ['Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara'],
            30000 => ['Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara'],
            40000 => ['Maluku', 'Maluku Utara'],
            55000 => ['Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan'],
        ];

        foreach ($groups as $cost => $provinces) {
            foreach ($provinces as $province) {
                FlatShippingRate::create(['province' => $province, 'cost' => $cost]);
            }
        }
    }
}

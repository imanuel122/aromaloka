<?php

namespace App\Support;

class ShippingEstimate
{
    /** Perkiraan lama pengiriman (hari) per kelompok provinsi: [[min, max], [provinsi...]]. */
    private const GROUPS = [
        [[2, 3], ['DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur']],
        [[3, 5], [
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
        ]],
        [[3, 5], ['Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur']],
        [[4, 6], ['Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara']],
        [[4, 6], ['Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara']],
        [[5, 8], ['Maluku', 'Maluku Utara']],
        [[6, 10], ['Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan']],
    ];

    private const DEFAULT = [4, 7];

    /** @return array{0:int,1:int} [min, max] hari */
    public static function days(string $province): array
    {
        foreach (self::GROUPS as [$range, $provinces]) {
            if (in_array($province, $provinces, true)) {
                return $range;
            }
        }

        return self::DEFAULT;
    }
}

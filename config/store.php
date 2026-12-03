<?php

return [
    'name' => 'AromaLoka',

    // Nomor WhatsApp toko dengan awalan 62 tanpa tanda +, contoh: 6281234567890
    'whatsapp' => env('STORE_WHATSAPP'),

    // Nama akun tanpa @ (opsional). Tombolnya hanya tampil kalau diisi.
    'instagram' => env('STORE_INSTAGRAM'),
    'tiktok' => env('STORE_TIKTOK'),
    'facebook' => env('STORE_FACEBOOK'),

    // Situs pelacakan tiap kurir. Ubah di sini kalau alamatnya berubah.
    // {phone4} akan diganti dengan 4 digit terakhir nomor HP penerima.
    'couriers' => [
        'JNT' => [
            'name' => 'J&T Express',
            'url' => 'https://jet.co.id/track',
            'hint' => 'Jika diminta, isi 4 digit terakhir nomor HP penerima ({phone4}).',
        ],
        'JNE' => [
            'name' => 'JNE',
            'url' => 'https://www.jne.co.id',
            'hint' => 'Buka menu Tracking Package, lalu tempel nomor resi.',
        ],
        'SiCepat' => [
            'name' => 'SiCepat',
            'url' => 'https://www.sicepat.com/checkAwb',
            'hint' => null,
        ],
    ],
];
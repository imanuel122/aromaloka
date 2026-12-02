# AromaLoka

Website e-commerce parfum lokal (B2C) dengan ukuran 30 ml, 50 ml, dan 100 ml. Dibuat sebagai praktik mata kuliah E-Commerce.

## Fitur

**Pelanggan (tanpa akun)**

- Katalog dengan filter aroma, ukuran, rentang harga, dan urutan, serta halaman detail produk (stok per ukuran, deskripsi aroma)
- Keranjang yang diperbarui langsung tanpa memuat ulang halaman
- Checkout dengan ongkir otomatis per provinsi dan pilihan kurir (JNT, JNE, SiCepat)
- Pembayaran lewat Midtrans Snap (transfer bank, e-wallet, QRIS) dengan webhook
- Lacak pesanan dengan nomor pesanan dan email atau nomor HP, termasuk resi dan tautan situs kurir
- Email konfirmasi pesanan

**Admin**

- Dashboard (pendapatan, stok menipis, produk terlaris, pesanan terbaru)
- Kelola pesanan: proses, input resi, catatan pengiriman, tandai selesai, batalkan
- Kelola produk dan varian (harga, stok, berat, gambar) serta tarif pengiriman
- Pesanan yang tidak dibayar kedaluwarsa otomatis dan stoknya dikembalikan

## Teknologi

Laravel, MySQL, Blade, Tailwind CSS (CDN), Alpine.js, Midtrans Snap (sandbox).

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `aromaloka`, atur koneksinya di `.env`, lalu:

```bash
php artisan migrate --seed
```

Isi kunci Midtrans sandbox di `.env` (Server Key, Client Key, dan Signature Secret Key dari Settings, Access Keys).

## Menjalankan

```bash
php artisan serve
php artisan schedule:work   # menjalankan pesanan kedaluwarsa otomatis
```

Akun admin awal: `admin@aromaloka.test` / `password`. Ganti dengan `php artisan admin:password admin@aromaloka.test`.

Data demo (opsional): `php artisan db:seed --class=DemoDataSeeder`. Hapus dengan `DELETE FROM orders WHERE notes = '[demo]';`.

## Webhook Midtrans

Isi **Payment Notification URL** di dashboard Midtrans dengan `https://alamat-publik/midtrans/notifikasi`. Untuk lokal, gunakan tunnel seperti ngrok. Tanpa webhook, status tetap bisa diperbarui lewat tombol "Cek status pembayaran".

Untuk menguji webhook tanpa tunnel: `php artisan midtrans:simulate NOMOR_PESANAN settlement`.

## Alur status pesanan

`pending` → `paid` → `processing` → `shipped` → `completed`, ditambah `expired` dan `cancelled`.

## Batasan

- Memakai Midtrans sandbox (tidak ada uang sungguhan)
- Tarif ongkir flat per provinsi, bukan tarif real-time kurir
- Estimasi tiba berupa perkiraan
- Satu tingkat akses admin

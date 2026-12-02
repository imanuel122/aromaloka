<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingLog extends Model
{
    // Judul riwayat. Halaman Lacak Pesanan memakai judul ini untuk mencari waktu tiap tahap.
    public const TEXT_CREATED = 'Pesanan dibuat';
    public const TEXT_PAID = 'Pembayaran diterima';
    public const TEXT_PROCESSING = 'Pesanan diproses';
    public const TEXT_SHIPPED = 'Pesanan dikirim';
    public const TEXT_RESI_UPDATED = 'Nomor resi diperbarui';
    public const TEXT_UPDATE = 'Update pengiriman';
    public const TEXT_DELIVERED = 'Pesanan diterima';
    public const TEXT_CANCELLED = 'Pesanan dibatalkan';
    public const TEXT_EXPIRED = 'Pesanan kedaluwarsa';

    protected $guarded = [];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

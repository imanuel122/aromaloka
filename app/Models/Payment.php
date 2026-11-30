<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    /** Status transaksi Midtrans yang berarti percobaan bayar ini gagal/berakhir. */
    public const FAILED_STATUSES = ['expire', 'cancel', 'deny', 'failure'];

    protected $guarded = [];

    protected $casts = [
        'raw_payload' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Lunas jika sudah ada waktu bayar (diisi hanya saat pembayaran benar-benar berhasil). */
    public function isSuccessful(): bool
    {
        return $this->paid_at !== null;
    }

    /** Percobaan sudah selesai: lunas atau gagal/kedaluwarsa. */
    public function isFinal(): bool
    {
        return $this->isSuccessful() || in_array($this->transaction_status, self::FAILED_STATUSES, true);
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_type) {
            null, '' => '-',
            'bank_transfer' => $this->bankTransferLabel(),
            'echannel' => 'Transfer Bank (Mandiri Bill)',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris' => 'QRIS',
            'credit_card' => 'Kartu Kredit/Debit',
            'cstore' => 'Gerai Retail',
            'dana' => 'DANA',
            default => Str::headline((string) $this->payment_type),
        };
    }

    private function bankTransferLabel(): string
    {
        $bank = data_get($this->raw_payload, 'va_numbers.0.bank');

        if ($bank) {
            return 'Transfer Bank ' . strtoupper($bank) . ' (VA)';
        }

        if (data_get($this->raw_payload, 'permata_va_number')) {
            return 'Transfer Bank Permata (VA)';
        }

        return 'Transfer Bank (Virtual Account)';
    }
}

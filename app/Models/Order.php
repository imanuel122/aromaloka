<?php

namespace App\Models;

use App\Support\ShippingEstimate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    /** Batas waktu pembayaran (jam) sejak pesanan dibuat. */
    public const PAYMENT_WINDOW_HOURS = 24;

    /** Pilihan kurir di checkout. */
    public const COURIERS = ['JNT', 'JNE', 'SiCepat'];

    private const LABELS = [
        self::STATUS_PENDING => 'Menunggu Pembayaran',
        self::STATUS_PAID => 'Sudah Dibayar',
        self::STATUS_PROCESSING => 'Diproses',
        self::STATUS_SHIPPED => 'Dikirim',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_EXPIRED => 'Kedaluwarsa',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    /** Istilah yang dilihat pembeli di halaman Lacak Pesanan. */
    private const TRACKING_LABELS = [
        self::STATUS_PENDING => 'Menunggu Pembayaran',
        self::STATUS_PAID => 'Sudah Dibayar',
        self::STATUS_PROCESSING => 'Sedang Dikemas',
        self::STATUS_SHIPPED => 'Dalam Pengiriman',
        self::STATUS_COMPLETED => 'Pesanan Diterima',
        self::STATUS_EXPIRED => 'Kedaluwarsa',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    private const BADGES = [
        self::STATUS_PENDING => 'bg-accent/20 text-earth',
        self::STATUS_PAID => 'bg-brand/15 text-brand-dark',
        self::STATUS_PROCESSING => 'bg-sky-100 text-sky-800',
        self::STATUS_SHIPPED => 'bg-indigo-100 text-indigo-800',
        self::STATUS_COMPLETED => 'bg-brand/15 text-brand-dark',
        self::STATUS_EXPIRED => 'bg-gray-200 text-gray-700',
        self::STATUS_CANCELLED => 'bg-gray-200 text-gray-700',
    ];

    protected $guarded = [];

    protected $casts = [
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ShippingLog::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getTrackingLabelAttribute(): string
    {
        return self::TRACKING_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::BADGES[$this->status] ?? 'bg-gray-200 text-gray-700';
    }

    /** True jika pembayaran sudah diterima (dibayar, diproses, dikirim, atau selesai). */
    public function getIsPaidAttribute(): bool
    {
        return in_array($this->status, [
            self::STATUS_PAID,
            self::STATUS_PROCESSING,
            self::STATUS_SHIPPED,
            self::STATUS_COMPLETED,
        ], true);
    }

    /**
     * Perkiraan tanggal tiba, contoh "6–8 Des 2026". Hanya untuk pesanan yang sedang berjalan.
     * Dihitung dari tanggal kirim (atau sehari setelah dibayar sebelum dikirim).
     */
    public function getEstimatedArrivalAttribute(): ?string
    {
        if (! in_array($this->status, [self::STATUS_PAID, self::STATUS_PROCESSING, self::STATUS_SHIPPED], true)) {
            return null;
        }

        $base = $this->shipped_at ?? $this->paid_at?->copy()->addDay() ?? now()->addDay();

        [$min, $max] = ShippingEstimate::days((string) $this->province);

        $from = $base->copy()->addDays($min)->locale('id');
        $to = $base->copy()->addDays($max)->locale('id');

        return $from->isSameMonth($to)
            ? $from->day . '–' . $to->translatedFormat('j M Y')
            : $from->translatedFormat('j M') . ' – ' . $to->translatedFormat('j M Y');
    }
}

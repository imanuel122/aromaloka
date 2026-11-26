<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['expires_at' => 'datetime', 'paid_at' => 'datetime', 'shipped_at' => 'datetime'];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function logs()
    {
        return $this->hasMany(ShippingLog::class);
    }
}

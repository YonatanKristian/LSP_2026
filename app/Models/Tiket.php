<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tiket extends Model
{
    protected $fillable = [
        'event_id',
        'tipe',
        'harga',
        'stok',
    ];

    // Tiket dimiliki oleh satu Event
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Tiket memiliki banyak DetailOrder
    public function detailOrders(): HasMany
    {
        return $this->hasMany(DetailOrder::class);
    }

    // Tiket dimiliki banyak Order melalui tabel detail_orders
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'detail_orders')
                    ->withPivot('jumlah', 'subtotal_harga');
    }
}
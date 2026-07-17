<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokasi',
        'aktif',
        'alamat',
        'kota',
        'provinsi',
        'kapasitas',
        'deskripsi',
    ];

    /**
     * Events that use this location.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Check if this location is used by any event.
     */
    public function isUsed(): bool
    {
        return $this->events()->exists();
    }
}

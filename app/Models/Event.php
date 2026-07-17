<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'gambar',
        'user_id',
        'kategori_id',
        'lokasi_id',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasiRelation()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function getLokasiAttribute($value)
    {
        return $this->lokasiRelation ? $this->lokasiRelation->nama_lokasi : $value;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function hasSales(): bool
    {
        return $this->orders()->exists();
    }

    // Event yang akan datang
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('tanggal_waktu', '>', now());
    }

    // Event yang sedang berlangsung (3 jam terakhir)
    public function scopeOngoing(Builder $query): Builder
    {
        return $query->whereBetween('tanggal_waktu', [
            now()->subHours(3),
            now()
        ]);
    }

    // Event yang sudah selesai
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('tanggal_waktu', '<', now()->subHours(3));
    }
    
    public function getImageUrlAttribute(): string
    {
        // Jika gambar berupa URL
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        // Jika file ada di storage
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return Storage::url($this->gambar);
        }

        // Default image
        return asset('images/konser.jpg');
    }
    
    public function getStatusAttribute()
    {
        if ($this->tanggal_waktu->isFuture()) {
            return 'Upcoming';
        }

        if ($this->tanggal_waktu->between(now()->subHours(3), now())) {
            return 'Ongoing';
        }

        return 'Completed';
    }

}

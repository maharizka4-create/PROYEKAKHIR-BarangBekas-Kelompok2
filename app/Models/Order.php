<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    // =========================================
    // KONSTANTA STATUS PESANAN
    // =========================================

    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const DIBAYAR = 'dibayar';
    public const DIKIRIM = 'dikirim';
    public const SELESAI = 'selesai';
    public const DIBATALKAN = 'dibatalkan';


    // =========================================
    // KOLOM YANG DAPAT DIISI
    // =========================================

    protected $fillable = [
        'kode',
        'user_id',
        'total_harga',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran',
        'dibayar_pada',
        'alamat_pengiriman',
        'diterima_pada',
        'kurir',
        'nomor_resi',
        'dikirim_pada',
    ];


    // =========================================
    // CASTING DATA
    // =========================================

    protected function casts(): array
    {
        return [
            'total_harga' => 'integer',
            'dibayar_pada' => 'datetime',
            'diterima_pada' => 'datetime',
            'dikirim_pada' => 'datetime',
        ];
    }


    // =========================================
    // RELASI DENGAN PEMBELI
    // =========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // =========================================
    // RELASI DETAIL PESANAN
    // =========================================

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }


    // =========================================
    // RELASI PEMBAYARAN
    // =========================================

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id');
    }


    // =========================================
    // PESANAN SIAP DIKIRIM
    // =========================================

    public function scopeSiapDikirim($query)
    {
        return $query->where(function ($q) {
            $q->where('status', self::DIBAYAR)
                ->orWhere(function ($cod) {
                    $cod->where('metode_pembayaran', 'cod')
                        ->where('status', self::MENUNGGU_PEMBAYARAN);
                });
        });
    }

    public function isSiapDikirim(): bool
    {
        return $this->status === self::DIBAYAR
            || (
                $this->metode_pembayaran === 'cod'
                && $this->status === self::MENUNGGU_PEMBAYARAN
            );
    }
}

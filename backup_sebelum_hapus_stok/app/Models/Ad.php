<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ad extends Model
{
    // STATUS IKLAN
    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const AKTIF = 'aktif';
    public const SELESAI = 'selesai';
    public const DITOLAK = 'ditolak';
    public const DIBATALKAN = 'dibatalkan';

    // STATUS PEMBAYARAN
    public const PEMBAYARAN_MENUNGGU = 'menunggu_pembayaran';
    public const PEMBAYARAN_DIBAYAR = 'dibayar';
    public const PEMBAYARAN_DITOLAK = 'ditolak';

    protected $fillable = [
        'user_id',
        'product_id',
        'ad_package_id',
        'product_name',
        'package_name',
        'price',
        'duration_days',
        'starts_at',
        'ends_at',
        'status',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_days' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    // RELASI KE PENGGUNA
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // RELASI KE PRODUK
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // RELASI KE PAKET IKLAN
    public function package(): BelongsTo
    {
        return $this->belongsTo(AdPackage::class, 'ad_package_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const DIBAYAR = 'dibayar';
    public const DITOLAK = 'ditolak';

    protected $fillable = [
        'order_id',
        'kode',
        'metode_pembayaran',
        'nominal',
        'status',
        'bukti_pembayaran',
        'diajukan_pada',
        'diverifikasi_pada',
        'diverifikasi_oleh',
        'catatan',
    ];
    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'diajukan_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'product_id',
        'buyer_id',
        'seller_id',
    ];

    // Produk yang sedang dibicarakan
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Pembeli dalam percakapan
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // Penjual dalam percakapan
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Semua pesan dalam percakapan
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}

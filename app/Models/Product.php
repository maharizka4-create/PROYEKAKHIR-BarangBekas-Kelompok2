<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const MENUNGGU = 'pending';
    public const DISETUJUI = 'approved';
    public const DITOLAK = 'rejected';

    protected $fillable = [
        'user_id',
        'category_id',
        'category',
        'name',
        'description',
        'price',
        'stock',
        'condition',
        'image',
        'status',
        'alasan_penolakan',
    ];

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        if (file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }

        try {
            return Storage::disk('supabase')->url($this->image);
        } catch (\Throwable) {
            return asset('storage/' . $this->image);
        }
    }
}

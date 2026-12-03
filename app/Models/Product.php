<?php

namespace App\Models;
use App\Models\Category;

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
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }  

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }
    
        // Jika sudah berupa URL lengkap
        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }
    
        // Gambar yang tersimpan di folder images lokal
        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }
    
        // Gambar produk di Supabase Storage
        try {
            return Storage::disk('supabase')->url($this->image);
        } catch (\Throwable $e) {
            return null;
        }
    }
    
}

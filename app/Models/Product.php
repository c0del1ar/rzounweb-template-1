<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'short_description',
        'price',
        'catalog',
        'image',
        'slug',
        'video_url',
        'download_url',
        'likes',
        'sales',
    ];
    protected $casts = [
        'price' => 'decimal:2',
    ];
    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'product_tags', 'product_id', 'tag_id');
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
    public function getImagePathAttribute()
    {
        return $this->image ? storage_path('app/public/' . $this->image) : null;
    }
    
    protected static function booted()
    {
        static::creating(function ($product) {
            // Cek jika slug belum diisi, lalu buat slug acak
            if (empty($product->slug)) {
                $product->slug = Str::random(7); // Atau bisa gunakan base64_encode jika diinginkan
            }
        });
    }
}

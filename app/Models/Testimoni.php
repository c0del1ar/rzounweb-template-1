<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    /** @use HasFactory<\Database\Factories\TestimoniFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'slug',
        'image',
        'price',
        'product_reff',
    ];

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'testimoni_tags', 'testimoni_id', 'tag_id');
    }
}

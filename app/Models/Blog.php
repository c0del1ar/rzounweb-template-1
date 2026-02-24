<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Tags;
use App\Models\User;
use App\Models\BlogPivot;

class Blog extends Model
{
    /** @use HasFactory<\Database\Factories\BlogFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'slug',
        'image',
        'author',
        'views',
        'published',
        'published_at',
    ];

    protected $casts = [
        'published' => 'boolean',
        'published_at' => 'datetime',
        'reactions' => 'array',
    ];

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'blog_tags', 'blog_id', 'tag_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeUnpublished($query)
    {
        return $query->where('published', false);
    }

    protected static function booted()
    {
        static::creating(function ($blog) {
            // Cek jika slug belum diisi, lalu buat slug acak
            if (empty($blog->slug)) {
                $blog->slug = Str::random(7); // Atau bisa gunakan base64_encode jika diinginkan
            }
        });
    }
}

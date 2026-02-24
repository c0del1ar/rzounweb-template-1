<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductTag extends Model
{
    /** @use HasFactory<\Database\Factories\ProductTagFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'tag_id',
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function tag()
    {
        return $this->belongsTo(Tags::class, 'tag_id');
    }
}

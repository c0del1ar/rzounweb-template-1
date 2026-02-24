<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimoniTag extends Model
{
    /** @use HasFactory<\Database\Factories\TestimoniTagFactory> */
    use HasFactory;

    protected $fillable = [
        'testimoni_id',
        'tag_id',
    ];

    public function testimoni()
    {
        return $this->belongsTo(Testimoni::class, 'testimoni_id');
    }

    public function tag()
    {
        return $this->belongsTo(Tags::class, 'tag_id');
    }
}

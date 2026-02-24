<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teamate extends Model
{
    /** @use HasFactory<\Database\Factories\TeamateFactory> */
    use HasFactory;

    protected $fillable = ['name', 'title', 'avatar'];
}

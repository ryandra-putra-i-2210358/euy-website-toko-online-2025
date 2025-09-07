<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Toy extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'price_coret',
        'stock',
        'image',
    ];

    public function images()
    {
        return $this->hasMany(ToyImage::class);
    }
}

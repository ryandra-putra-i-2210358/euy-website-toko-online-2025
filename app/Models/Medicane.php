<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicane extends Model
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
        return $this->hasMany(MedicaneImage::class);
    }
}

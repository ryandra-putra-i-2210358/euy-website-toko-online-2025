<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FruitImage extends Model
{
    use HasFactory;

    protected $fillable = [
        
        'fruit_id',
        'image',
    ];

    public function fruit()
    {
        return $this->belongsTo(Fruit::class);
    }
}

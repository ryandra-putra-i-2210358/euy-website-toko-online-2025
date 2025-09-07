<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FashionImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'fashion_id',
        'image',
    ];

    public function fashion()
    {
        return $this->belongsTo(Fashion::class);
    }
}

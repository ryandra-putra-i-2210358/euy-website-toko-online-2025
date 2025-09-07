<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectronicImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'electronic_id',
        'image',
    ];

    public function electronic()
    {
        return $this->belongsTo(Electronic::class);
    }
}

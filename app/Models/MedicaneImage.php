<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicaneImage extends Model
{
    use HasFactory;
    protected $fillable = [
        
        'medicane_id',
        'image',
    ];

    public function medicane()
    {
        return $this->belongsTo(Medicane::class);
    }
}

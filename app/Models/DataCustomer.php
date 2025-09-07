<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataCustomer extends Model
{
    use HasFactory;

    protected $table = 'data_customers';

    // Jika ingin tentukan kolom yang boleh diisi (fillable)
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'status',
        'photo',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamImage extends Model
{
    protected $table = 'team_images';

    protected $fillable = ['team_id', 'image', 'type'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

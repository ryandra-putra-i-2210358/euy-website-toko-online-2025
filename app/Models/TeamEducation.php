<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamEducation extends Model
{
    protected $table = 'team_educations';

    protected $fillable = ['team_id', 'school_name', 'degree', 'year'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

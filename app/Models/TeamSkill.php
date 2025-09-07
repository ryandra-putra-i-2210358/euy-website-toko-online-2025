<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamSkill extends Model
{
    protected $table = 'team_skills';

    protected $fillable = ['team_id', 'skill_name', 'level'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

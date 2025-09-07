<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'email', 'as_work', 'description', 'umur', 'image'];

    public function skills()
    {
        return $this->hasMany(TeamSkill::class);
    }

    public function educations()
    {
        return $this->hasMany(TeamEducation::class);
    }

    public function images()
    {
        return $this->hasMany(TeamImage::class);
    }

    // Hanya sertifikat
    public function certificates()
    {
        return $this->hasMany(TeamImage::class)->where('type', 'certificate');
    }

    // Hanya foto tambahan
    public function additionalPhotos()
    {
        return $this->hasMany(TeamImage::class)->where('type', 'photo');
    }
}

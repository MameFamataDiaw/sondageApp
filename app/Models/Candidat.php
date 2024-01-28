<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function programmes(){
        return $this->hasMany(Programme::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function getTotalLikes()
    {
        return $this->programmes()->sum('likes');
    }

    public function getTotalDislikes()
    {
        return $this->programmes()->sum('dislikes');
    }
}

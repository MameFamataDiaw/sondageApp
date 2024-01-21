<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSimple extends Model
{
    use HasFactory;

    // public function isSimpleUser()
    // {
    //     // Ajoutez ici la logique pour déterminer si l'utilisateur a le rôle d'utilisateur simple
    //     return $this->role === 'simple_user';
    // }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}

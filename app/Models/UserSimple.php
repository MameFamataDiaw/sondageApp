<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User;

class UserSimple extends Model
{
    use HasFactory;

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    /**
     * Les programmes pour lesquels l'utilisateur a voté.
     */
    public function votedProgrammes()
    {
        return $this->belongsToMany(Programme::class, 'votes')->withPivot('vote_type');
    }

    /**
     * Vérifie si l'utilisateur a déjà voté pour un programme.
     */
    public function hasVoted(Programme $programme)
    {
        return $this->votedProgrammes()->where('programme_id', $programme->id)->exists();
    }
}

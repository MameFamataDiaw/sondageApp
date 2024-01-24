<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;
    protected $fillable = [
        'titre',
        'contenu',
        'candidat_id',
        'secteur_id',
        'likes',
        'dislikes'
    ];

    public function candidat(){
        return $this->belongsTo(Candidat::class);
    }
    public function secteur(){
        return $this->belongsTo(Secteur::class,'secteur_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
        // return $this->belongsToMany(UserSimple::class, 'votes')->withPivot('vote_type');
    }

    // Dans le modèle Programme
    public function toggleVote($userId, $voteType)
    {
        $existingVote = Vote::where('user_id', $userId)
            ->where('programme_id', $this->id)
            ->first();

        if ($existingVote) {
            if ($existingVote->vote_type === $voteType) {
                // Supprimer le vote existant s'il est du même type que le nouveau vote
                $this->decrement($voteType . 's');
                $existingVote->delete();
            } else {
                // Mettre à jour le type de vote s'il est de type différent
                $this->decrement($existingVote->vote_type . 's');
                $existingVote->update(['vote_type' => $voteType]);
                $this->increment($voteType . 's');
            }
        } else {
            // Ajouter un nouveau vote
            $this->increment($voteType . 's');

            Vote::create([
                'user_id' => $userId,
                'programme_id' => $this->id,
                'vote_type' => $voteType,
            ]);
        }

        return $this->$voteType . 's';
    }

    
    // public function like()
    // {
    //     $this->increment('likes');
    // }

    // public function dislike()
    // {
    //     $this->increment('dislikes');
    // }
}
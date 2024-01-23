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
        return $this->belongsToMany(UserSimple::class, 'votes')->withPivot('vote_type');
    }

    // public function toggleVote($voteType)
    // {
    //     // Vérifier le type de vote et mettre à jour les colonnes en conséquence
    //     if ($voteType === 'like') {
    //         $this->likes += 1;
    //         $this->dislikes -= ($this->dislikes > 0) ? 1 : 0;
    //     } elseif ($voteType === 'dislike') {
    //         $this->dislikes += 1;
    //         $this->likes -= ($this->likes > 0) ? 1 : 0;
    //     }

    //     $this->save();
    // }
    
    // public function like()
    // {
    //     $this->increment('likes');
    // }

    // public function dislike()
    // {
    //     $this->increment('dislikes');
    // }
}
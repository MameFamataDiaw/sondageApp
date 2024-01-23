<?php

namespace App\Http\Livewire;

use App\Models\Vote;
use Livewire\Component;
use App\Models\Programme;
use Illuminate\Support\Facades\Auth;

class VoteComponent extends Component
{
    // public function render()
    // {
    //     $programme = Programme::withCount(['votes as likes' => function($query){
    //         $query->where('vote_type', 'like');
    //     }, 'votes as dislikes' => function ($query){
    //         $query->where('vote_type', 'dislike');
    //     }])->get();

    //     return view('livewire.vote-component',compact('programme'));
    // }

    // public function like($programmeId)
    // {
    //     $user = Auth::user();

    //     //On verifie si l'utilisateur a deja vote pour ce programme
    //     $existingVote = Vote::where('user_id', $user->id)->where('programme_id', $programmeId)->first();

    //     if (!$existingVote) {
    //         //on cree un nouveau vote pour j'aime
    //         Vote::create([
    //             'user_id' => $user->id,
    //             'programme_id' => $programmeId,
    //             'vote_type' => 'like',
    //         ]);

    //         //on met a jour le nombre de likes dans le modele Programme
    //         Programme::find($programmeId)->increment('likes');
    //     }

    //     //on rafraichi la vue livewire
    //     $this->render();
    // }

    // public function dislike($programmeId)
    // {
    //     $user = Auth::user();

    //     // on vérifie si l'utilisateur a déjà voté pour ce programme
    //     $existingVote = Vote::where('user_id', $user->id)
    //         ->where('programme_id', $programmeId)
    //         ->first();

    //     if (!$existingVote) {
    //         // on crée un nouveau vote pour "je n'aime pas"
    //         Vote::create([
    //             'user_id' => $user->id,
    //             'programme_id' => $programmeId,
    //             'vote_type' => 'dislike',
    //         ]);

    //         // on met à jour le nombre de dislikes dans le modèle Programme
    //         Programme::find($programmeId)->increment('dislikes');
    //     }

    //     // on rafraîchit la vue Livewire
    //     $this->render();
    // }

}

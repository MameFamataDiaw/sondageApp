<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{

    public function like(Programme $programme)
    {
        $user = Auth::user();
        
        //Vérifier si l'utilisateur a déjà voté pour ce programme
        $existingVote = Vote::where('user_id',$user->id)->where('programme_id', $programme->id)->first();

        if ($existingVote) {
            // L'utilisateur a déjà voté, on peut choisir de ne rien faire ou de mettre à jour le vote existant
            // Par exemple, on peut choisir de ne pas permettre aux utilisateurs de modifier leur vote
            return redirect()->back()->with('error', 'Vous avez deja vote pour ce programme.');
             //$existingVote->update(['vote_type' => 'like']);
        } else {
            //creer un nouveau vote pour "j'aime"
            Vote::create([
                'user_id' => $user->id,
                'programme_id' => $programme->id,
                'vote_type' => 'like',
            ]);

            //Mettre a jour le  nombre de likes dans le modele programme
            $programme->increment('likes');
        }
        return redirect()->back();
    }

    public function dislike(Programme $programme)
    {
        $user = Auth::user();

        // Vérifier si l'utilisateur a déjà voté pour ce programme
        $existingVote = Vote::where('user_id', $user->id)
            ->where('programme_id', $programme->id)
            ->first();

        if ($existingVote) {
            // L'utilisateur a déjà voté, on peut choisir de ne rien faire ou de mettre à jour le vote existant
            // Par exemple, on peut choisir de ne pas permettre aux utilisateurs de modifier leur vote
            return redirect()->back()->with('error', 'Vous avez déjà voté pour ce programme.');
            // $existingVote->update(['vote_type' => 'dislike']);
        } else {
            // Créer un nouveau vote pour "je n'aime pas"
            Vote::create([
                'user_id' => $user->id,
                'programme_id' => $programme->id,
                'vote_type' => 'dislike',
            ]);

            // Mettre à jour le nombre de dislikes dans le modèle Programme
            $programme->increment('dislikes');
        }

        return redirect()->back();
    }
    // public function voterPositif($id)
    // {
    //     return $this->toggleVote($id, 'like');
    // }

    // public function voterNegatif($id)
    // {
    //     return $this->toggleVote($id, 'dislike');
    // }
    
    // public function toggleVote($id, $type)
    // {
    //     $programme = Programme::findOrFail($id);
    //     $existingVote = Vote::where('user_id', auth()->id())
    //                     ->where('programme_id', $programme->id)
    //                     ->first();
    //     if (!$existingVote) {
    //         $existingVote->delete();
    //         if ($type === 'like') {
    //             $programme->votes_positifs -= 1;
    //         } elseif ($type === 'dislike') {
    //             $programme->votes_negatifs -= 1;
    //         }
    //     }else {
    //         // Créez un nouveau vote positif
    //         $vote = new Vote([
    //         'user_id' => auth()->id(),
    //         'programme_id' => $programme->id,
    //         'vote' => 'like',
    //         ]);
    //     }
    //     $vote->save();
    //     // Incrémente le compteur de votes du programme
    //         if ($type === 'like') {
    //             $programme->votes_positifs += 1;
    //         } elseif ($type === 'dislike') {
    //             $programme->votes_negatifs += 1;
    //         }
    //         $programme->save();

    //         return redirect()->back();
    // }
}

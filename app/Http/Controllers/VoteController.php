<?php

namespace App\Http\Controllers;

use App\Models\UserSimple;
use App\Models\Programme;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{


    public function like($programmeId)
    {
        $programme = Programme::findOrFail($programmeId);
        $user = Auth::user();

        // Vérifier si l'utilisateur a déjà voté pour ce programme
        $existingVote = Vote::where('user_id', $user->id)
            ->where('programme_id', $programmeId)
            ->first();

        if ($existingVote) {
            if ($existingVote->vote_type === 'like') {
                // L'utilisateur a déjà voté en tant que like, retourner une réponse indiquant cela
                return response()->json(['alreadyVoted' => true]);
            } else {
                // L'utilisateur a voté précédemment en tant que dislike, mettre à jour le vote vers like
                $existingVote->update(['vote_type' => 'like']);
            }
        } else {
            // L'utilisateur n'a pas voté, incrémenter les likes
            $programme->increment('likes');

            // Enregistrer le vote de l'utilisateur
            Vote::create([
                'user_id' => $user->id,
                'programme_id' => $programmeId,
                'vote_type' => 'like',
            ]);
        }

        return response()->json(['likes' => $programme->likes]);
    }

    public function dislike($programmeId)
    {
        $programme = Programme::findOrFail($programmeId);
        $user = Auth::user();

        // Vérifier si l'utilisateur a déjà voté pour ce programme
        $existingVote = Vote::where('user_id', $user->id)
            ->where('programme_id', $programmeId)
            ->first();

        if ($existingVote) {
            if ($existingVote->vote_type === 'dislike') {
                // L'utilisateur a déjà voté en tant que dislike, retourner une réponse indiquant cela
                return response()->json(['alreadyVoted' => true]);
            } else {
                // L'utilisateur a voté précédemment en tant que like, mettre à jour le vote vers dislike
                $existingVote->update(['vote_type' => 'dislike']);
            }
        } else {
            // L'utilisateur n'a pas voté, incrémenter les dislikes
            $programme->increment('dislikes');

            // Enregistrer le vote de l'utilisateur
            Vote::create([
                'user_id' => $user->id,
                'programme_id' => $programmeId,
                'vote_type' => 'dislike',
            ]);
        }

        return response()->json(['dislikes' => $programme->dislikes]);
    }




    // public function like($programmeId)
    // {
    //     return $this->toggleVote($programmeId, 'like');
    // }

    // public function dislike($programmeId)
    // {
    //     return $this->toggleVote($programmeId, 'dislike');
    // }

    // private function toggleVote($programmeId, $voteType)
    // {
    //     $programme = Programme::findOrFail($programmeId);
    //     $user = Auth::user();

    //     $existingVote = Vote::where('user_id', $user->id)
    //         ->where('programme_id', $programmeId)
    //         ->first();
    //         // ->whereIn('vote_type', [$voteType, $this->getOppositeVoteType($voteType)])
    //         // ->get();

    //         if ($existingVote) {
    //             // L'utilisateur a déjà voté, retirer le vote existant
    //             if ($existingVote->vote_type == $voteType) {
    //                 // Si le vote existant est du même type que le nouveau vote, supprimer le vote
    //                 $programme->decrement($voteType . 's');
    //                 $existingVote->delete(); // Supprimer le vote existant
    //             } else {
    //                 // Si le vote existant est de type différent, mettre à jour le type de vote
    //                 $programme->decrement($existingVote->vote_type . 's');
    //                 $existingVote->update(['vote_type' => $voteType]);
    //                 $programme->increment($voteType . 's');
    //             }
    //         } else {
    //             // L'utilisateur n'a pas voté, incrémenter les likes ou dislikes
    //             $programme->increment($voteType . 's');
        
    //             // Enregistrer le vote de l'utilisateur
    //             Vote::create([
    //                 'user_id' => $user->id,
    //                 'programme_id' => $programmeId,
    //                 'vote_type' => $voteType,
    //             ]);
    //         }
        
    //         return response()->json([$voteType . 's' => $programme->$voteType . 's']);
    // }

}
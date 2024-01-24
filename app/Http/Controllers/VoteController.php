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
                $programme->increment('likes');
                $programme->decrement('dislikes');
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
              
        return response()->json(['likes' => $programme->likes, 'dislikes' => $programme->dislikes]);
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
                $programme->increment('dislikes');
                $programme->decrement('likes');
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

        return response()->json(['dislikes' => $programme->dislikes, 'likes' => $programme->likes]);
    }

    public function destroy($id)
    {
        $vote = Vote::find($id);
        $vote->delete();
        return redirect()->back()->with('message','Vote supprime avec succes');
    }
}
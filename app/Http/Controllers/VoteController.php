<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Programme;
use Illuminate\Http\Request;

class VoteController extends Controller
{

    public function voterPositif($id)
    {
        return $this->toggleVote($id, 'like');
    }

    public function voterNegatif($id)
    {
        return $this->toggleVote($id, 'dislike');
    }
    
    public function toggleVote($id, $type)
    {
        $programme = Programme::findOrFail($id);
        $existingVote = Vote::where('user_id', auth()->id())
                        ->where('programme_id', $programme->id)
                        ->first();
        if (!$existingVote) {
            $existingVote->delete();
            if ($type === 'like') {
                $programme->votes_positifs -= 1;
            } elseif ($type === 'dislike') {
                $programme->votes_negatifs -= 1;
            }
        }else {
            // Créez un nouveau vote positif
            $vote = new Vote([
            'user_id' => auth()->id(),
            'programme_id' => $programme->id,
            'vote' => 'like',
            ]);
        }
        $vote->save();
        // Incrémente le compteur de votes du programme
            if ($type === 'like') {
                $programme->votes_positifs += 1;
            } elseif ($type === 'dislike') {
                $programme->votes_negatifs += 1;
            }
            $programme->save();

            return redirect()->back();
    }
}

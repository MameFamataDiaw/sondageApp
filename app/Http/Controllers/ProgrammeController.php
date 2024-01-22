<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Programme;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function show(Programme $programme)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function edit(Programme $programme)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Programme $programme)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function destroy(Programme $programme)
    {
        //
    }
    public function showDetails($id)
    {
        $programme = Programme::findOrFail($id);
        return view('admin.programmes.details', compact('programme'));
    }

    // public function voterPositif($id)
    // {
    //     $programme = Programme::findOrFail($id);
    //     $existingVote = Vote::where('user_id', auth()->id())
    //                     ->where('programme_id', $programme->id)
    //                     ->first();
    //                     if (!$existingVote) {
    //                         // Créez un nouveau vote positif
    //                         $vote = new Vote();
    //                         $vote->user_id = auth()->id();
    //                         $vote->programme_id = $programme->id;
    //                         $vote->vote = 'positif';
    //                         $vote->save();
                    
    //                         // Incrémentez le compteur de votes positifs du programme
    //                         $programme->votes_positifs += 1;
    //                         $programme->save();
    //                     }
    //                     return redirect()->back();
    // }
    // public function voterNegatif($id)
    // {
    //     $programme = Programme::findOrFail($id);
    //     $existingVote = Vote::where('user_id', auth()->id())
    //                     ->where('programme_id', $programme->id)
    //                     ->first();
    //                     if (!$existingVote) {
    //                         // Créez un nouveau vote négatif
    //                         $vote = new Vote();
    //                         $vote->user_id = auth()->id();
    //                         $vote->programme_id = $programme->id;
    //                         $vote->vote = 'negatif';
    //                         $vote->save();
                    
    //                         // Incrémentez le compteur de votes négatifs du programme
    //                         $programme->votes_negatifs += 1;
    //                         $programme->save();
    //                     }
                    
    //                     return redirect()->back();
    // }
}

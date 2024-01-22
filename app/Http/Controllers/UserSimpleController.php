<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Programme;
use App\Models\UserSimple;
use Illuminate\Http\Request;

class UserSimpleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $candidat = Candidat::all();
        return view('user.listeCandidatsUser', compact('candidat'));
    }

    public function indexP()
    {
        $programme = Programme::with('secteur')->get();
        return view('user.listeProgrammesUser', compact('programme'));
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
     * @param  \App\Models\UserSimple  $userSimple
     * @return \Illuminate\Http\Response
     */
    public function show(UserSimple $userSimple)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UserSimple  $userSimple
     * @return \Illuminate\Http\Response
     */
    public function edit(UserSimple $userSimple)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UserSimple  $userSimple
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UserSimple $userSimple)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UserSimple  $userSimple
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserSimple $userSimple)
    {
        //
    }

    public function showDetails($id)
    {
        $programme = Programme::findOrFail($id);
        return view('user.detailsProgrammeUser', compact('programme'));
    }

    // public function voterPositif(Programme $programme)
    // {
    //         auth()->user()->votes()->updateOrCreate(
    //         ['programme_id' => $programme->id],
    //         ['vote' => 'like']
    //     );

    //     return redirect()->back();
    // }
    // public function voterNegatif(Programme $programme)
    // {
    //     auth()->user()->votes()->updateOrCreate(
    //         ['programme_id' => $programme->id],
    //         ['vote' => 'dislike']
    //     );

    // return redirect()->back();
    // }

    public function programmesParCandidat(Candidat $candidat)
    {
        $programmesParSecteur = Programme::where('candidat_id', $candidat->id)->with('secteur')->get();
        return view('user.programmesParCandidat', compact('programmesParSecteur', 'candidat'));
    }
}

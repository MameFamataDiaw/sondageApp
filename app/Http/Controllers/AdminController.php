<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.programmes.listeProgrammes');
    }
    public function liste()
    {
        $candidat = Candidat::all();
        return view('admin.candidats.listeCandidats',compact('candidat'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.programmes.ajouterProgramme');
    }
    public function ajouter()
    {
        return view('admin.candidats.ajouterCandidat');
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
    public function storeCandidat(Request $request)
    {
        $user=Auth()->user();
        $userid = $user->id;
        $name = $user->name;
        $usertype = $user->usertype;

        $candidat = new Candidat;
        $candidat->photo = $request->photo;
        $candidat->prenom = $request->prenom;
        $candidat->nom = $request->nom;
        $candidat->parti = $request->parti;
        $candidat->programme = $request->programme;
        $candidat->user_id = $userid;
        $candidat->name = $name;
        $candidat->usertype = $usertype;
        
        $candidat->save();
        return redirect()->back()->with('message','candidat added successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function deleteCandidat($id)
    {
        $candidat = Candidat::find($id);
        $candidat->delete();
        return redirect()->back()->with('message','candidat deleted successfully');
    }
}

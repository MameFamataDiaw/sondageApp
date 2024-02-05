<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Secteur;
use App\Models\Candidat;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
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
        $programmesParSecteur = Programme::with('secteur')->get();
        return view('admin.programmes.listeProgrammes',compact('programmesParSecteur'));
    }
    public function liste()
    {
        $candidat = Candidat::all();

        // Trier les candidats par le nombre total de likes, puis par le nombre de dislikes en cas d'égalité
        $candidat = Candidat::withCount(['programmes as total_likes' => function ($query) {
            $query->select(DB::raw('coalesce(sum(likes), 0)'));
        }, 'programmes as total_dislikes' => function ($query) {
            $query->select(DB::raw('coalesce(sum(dislikes), 0)'));
        }])
        ->orderByDesc('total_likes')
        ->orderBy('total_dislikes')
        ->get();

        return view('admin.candidats.listeCandidats',compact('candidat'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $candidat = Candidat::all();
        $secteur = Secteur::all();
        return view('admin.programmes.ajouterProgramme',compact('candidat','secteur'));
    }
    // public function createSecteur()
    // {
    //     $secteur = Secteur::all();
    //     return view('admin.secteur.listeSecteurs',compact('secteur'));
    // }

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
        // Vérifier si le candidat a déjà un programme dans le secteur sélectionné
        $existingProgram = Programme::where('candidat_id', $request->candidat_id)->where('secteur_id', $request->secteur_id)->first();

        // Si un programme existe déjà, renvoyer une erreur
        if ($existingProgram) {
            return redirect()->back()->with('error', 'Le candidat a deja un programme dans ce s ecteur.');
        }

        $secteurId = $request->input('secteur_id');
        $disableDropdown = false;  // Initialiser la variable

        // Si le secteur_id n'est pas défini, vérifiez le champ nouveau_secteur
        if (!$secteurId && $request->filled('nouveau_secteur')) {
            // Créer un nouveau secteur et récupérer son ID
            $nouveauSecteur = Secteur::create(['nomSecteur' => $request->input('nouveau_secteur')]);
            // dd($nouveauSecteur);
            $secteurId = $nouveauSecteur->id;

            // Désactiver la liste déroulante
            $disableDropdown = true;

        }

        // dd('secteurId après condition:', $secteurId);

        //Creer le programme
        $programme = new Programme;
        $programme->titre = $request->titre;
        $programme->contenu = $request->contenu;
        $programme->candidat_id = $request->candidat_id;
        $programme->secteur_id = $secteurId;

        $programme->save();

        // Récupérez à nouveau la liste des secteurs après avoir ajouté un nouveau secteur
        $secteurList = Secteur::all();

        // Ajouter la liste mise à jour des secteurs à la session
        session()->flash('secteur', $secteurList);

        return redirect()->back()->with(['message', 'Programme enregistré avec succès', 'disableDropdown' => $disableDropdown]);
        // dd($secteurId, $programme);
    }
    public function storeCandidat(Request $request)
    {
        $user=Auth()->user();
        $userid = $user->id;
        $name = $user->name;
        $usertype = $user->usertype;

        $request->validate([
            'photo' => 'required',
            'prenom' => 'required|string',
            'nom' => 'required|string',
            'parti' => 'required|string|unique:candidats,parti',
        ]);

        $candidat = new Candidat;
        $candidat->photo = $request->photo;
        $candidat->prenom = $request->prenom;
        $candidat->nom = $request->nom;
        $candidat->parti = $request->parti;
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
        $programme=Programme::find($id);
        $secteur = Secteur::all();
        return view('admin.programmes.modifierProgramme',compact('programme','secteur'));
    }

    public function editCandidat($id)
    {
        $candidat=Candidat::find($id);
        return view('admin.candidats.modifierCandidat',compact('candidat'));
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

        // Validation des données
        $request->validate([
            'titre' => 'required',
            'contenu' => 'required',
            'secteur_id' => 'required|exists:secteurs,id',
            'candidat_id' => 'required',
        ]);

        $programme = Programme::find($id);

        if (!$programme) {
            return redirect()->back()->with('error', 'Programme not found');
        }

        $programme->titre=$request->titre;
        $programme->contenu=$request->contenu;
        $programme->secteur_id=$request->secteur_id;
        $programme->candidat_id=$request->candidat_id;
        $programme->save();
        return redirect()->back()->with('message','programme updated successfully');
    }
    public function updateCandidat(Request $request, $id)
    {
        $candidat = Candidat::find($id);
        $candidat->photo=$request->photo;
        $candidat->prenom=$request->prenom;
        $candidat->nom=$request->nom;
        $candidat->parti=$request->parti;
        // $candidat->programme=$request->programme;
        $candidat->save();
        return redirect()->back()->with('message','candidat updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $programme = Programme::find($id);
        $programme->delete();
        return redirect()->back()->with('message','programme deleted successfully');
    }
    public function deleteCandidat($id)
    {
        $candidat = Candidat::find($id);
        $candidat->delete();
        return redirect()->back()->with('message','candidat deleted successfully');

    }
    public function programmeParCandidatA(Candidat $candidat)
    {
        $programmesParSecteur = Programme::where('candidat_id', $candidat->id)->with('secteur')->get();
        return view('admin.programmes.programmeParCandidatA', compact('programmesParSecteur', 'candidat'));
    }

    public function showVotes($programmeId)
    {
        $programme = Programme::findOrFail($programmeId);
        $votes = Vote::where('programme_id', $programmeId)->with('user')->get();

        return view('admin.votes.show', compact('programme', 'votes'));
    }

    // public function showDetails($id)
    // {
    //     $programme = Programme::findOrFail($id);
    //     return view('admin.programmes.details', compact('programme'));
    // }
}

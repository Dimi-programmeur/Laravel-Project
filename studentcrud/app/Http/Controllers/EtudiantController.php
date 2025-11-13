<?php

namespace App\Http\Controllers;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use App\Http\Requests\FormValidateRequest;

class EtudiantController extends Controller
{
    public function index(){
        $etudiants = Etudiant::orderBy("nom","asc")->paginate(10);
        return view('/etudiant', compact("etudiants"));
    }

    public function create(){
        $classes = Classe::all();
        return view('/createEtudiant', compact("classes"));
    }

    public function store(FormValidateRequest $request){
    
        $etudiant = new Etudiant();
        $etudiant->nom = $request->nom;
        $etudiant->prenom = $request->prenom;
        $etudiant->classe_id = $request->classe;

        $etudiant->save();

        return redirect()->route('etudiant')->with('status', 'L\'etudiant a bien été enregistré.');
    }

    public function show(string $id){
        $etudiant = Etudiant::find($id);
        $classes = Classe::all()->except($etudiant->classe_id);

        return view('edit', compact('etudiant', 'classes'));
    }
    public function update(FormValidateRequest $request, string $id){

        $etudiant = Etudiant::find($id);
        $etudiant->nom = $request->nom;
        $etudiant->prenom = $request->prenom;
        $etudiant->classe_id = $request->classe;

        $etudiant->update();
        
        return redirect()->route('etudiant')->with('status', 'L\'etudiant a bien été modifier.');
    }

    public function destroy(string $id){
        $etudiant = Etudiant::find($id);

        $etudiant->delete();
        return redirect()->route('etudiant')->with('status', 'L\'etudiant a bien été supprimer.');
    }
}

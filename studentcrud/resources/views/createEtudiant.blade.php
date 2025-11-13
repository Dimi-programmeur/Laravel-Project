@extends('layouts.master')

@section('contenu')
    <div class="my-3 p-3 bg-body rounded shadow-sm">
        <h3 class="border-bottom pb-2 mb-4">Ajout d'un nouveau etudiant</h3>
        <div class="mt-4">
            <form style="width: 60%;" method="POST" action="{{  route('etudiant.ajouter')}}">
                @csrf
                @method('POST')
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nom de l'etudiant</label>
                <input type="text" class="form-control" name="nom">
                @error('nom')
                    <span class="error" style="color: red">{{  $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Prenom</label>
                <input type="text" class="form-control" name="prenom">
                @error('prenom')
                    <span class="error" style="color: red">{{  $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="exampleInputPassword1" for="form-label">Classe</label>
                <select class="form-control" name="classe">
                    <option value="">Selectionnez un niveau</option>
                    @foreach($classes as $classe)
                        <option value="{{  $classe->id}}">{{  $classe->libelle}}</option>
                    @endforeach
                </select>
                @error('classe')
                    <span class="error" style="color: red">{{  $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{  route('etudiant')}}" class="btn btn-danger">Annuler</a>
            </form>
        </div>
    </div>
@endsection
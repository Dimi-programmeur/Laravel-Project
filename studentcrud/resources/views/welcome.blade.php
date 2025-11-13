@extends('layouts.master')

@section('contenu')
    <div class="my-3 p-3 bg-body rounded shadow-sm">
        <h3 class="border-bottom pb-2 mb-4">Bienvenue dans notre application</h3>
        <p>Il y'a actuellement {{  $compt}} Etudiants.</p>
        <div class="d-flex justify-content-between mb-2">
            <div><a href="{{  route('etudiant.create')}}" class="btn btn-primary">Ajouter un nouvel etudiant</a></div>
        </div>
    </div>
@endsection 
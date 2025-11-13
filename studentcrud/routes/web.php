<?php
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;
use App\Models\Etudiant;

Route::get('/', function () {
    $nb = Etudiant::all();
    $compt = count($nb);
    return view('welcome', ['compt'=>$compt]);
})->name('accueil'); 

Route::get('/etudiant', [EtudiantController::class, "index"])->name("etudiant");

Route::get('/etudiant/create', [EtudiantController::class, "create"])->name("etudiant.create");

Route::post('/etudiant/create', [EtudiantController::class, "store"])->name("etudiant.ajouter");

Route::get('/etudiant/{id}/show', [EtudiantController::class, "show"])->name("etudiant.show");

Route::put('/etudiant/{id}/update', [EtudiantController::class, "update"])->name("etudiant.update");

Route::get('/etudiant/{id}/destroy', [EtudiantController::class, "destroy"])->name("etudiant.destroy");
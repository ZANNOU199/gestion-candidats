<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidat;       
use App\Models\AutoEcole;     
use App\Models\Session;        
use App\Models\Centre;  

class CandidatController extends Controller
{
    
    public function index() {
    $candidats = Candidat::with(['autoEcole','categorie','session','centre'])->get();
    return view('candidats.index', compact('candidats'));
}


    
    public function create()
{
    return view('candidats.create'); // le fichier create.blade.php
}


    
    public function store(Request $request) {
    $request->validate([
        'npi' => 'required|unique:candidats',
        'nom' => 'required',
        'prenom' => 'required',
        'auto_ecole_id' => 'required|exists:auto_ecoles,id',
        'categorie_id' => 'required|exists:categories,id',
        'session_id' => 'required|exists:sessions,id',
        'centre_id' => 'required|exists:centres,id',
    ]);

    Candidat::create($request->all());
    return redirect()->route('candidats.index')->with('success', 'Candidat ajouté avec succès');
}


    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    
    public function destroy(string $id)
    {
        //
    }
}

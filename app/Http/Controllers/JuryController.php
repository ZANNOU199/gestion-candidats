<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jury;
use App\Models\Session;
use App\Models\Categorie;


class JuryController extends Controller
{
        public function index(Request $request)
    {
        
        $session_id = $request->session_id;
        $categorie_id = $request->categorie_id;
        $jury_id = $request->jury_id;

        
        $jurys = Jury::with([
            'examinateur',
            'candidats.categorie',
            'candidats'
        ])
        ->when($jury_id, fn($q) => $q->where("id", $jury_id))
        ->when($session_id, fn($q) =>
            $q->whereHas("candidats", fn($q2) =>
                $q2->where("session_id", $session_id)
            )
        )
        ->when($categorie_id, fn($q) =>
            $q->whereHas("candidats", fn($q2) =>
                $q2->where("categorie_id", $categorie_id)
            )
        )
        ->get();

        // Données pour les filtres
        $sessions = Session::all();
        $categories = Categorie::all();

        return view("jurys.index", compact("jurys", "sessions", "categories"));
    }

    
    public function create()
    {
        //
    }

   
    public function store(Request $request)
    {
        //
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

<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Centre;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    
    public function create()
    {
        $centres = Centre::all(); // Pour charger la liste des centres dans le select
        return view('sessions.create', compact('centres'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'heure' => 'required',
            'centre_id' => 'required|exists:centres,id',
        ]);

        Session::create([
            'date' => $request->date,
            'heure' => $request->heure,
            'centre_id' => $request->centre_id,
        ]);

        return redirect()->back()->with('success', '✅ Session ajoutée avec succès');
    }

    public function index()
    {
        $sessions = Session::with('centre')->get();
        return view('sessions.index', compact('sessions'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Centre;        
use App\Models\Categorie;     
use App\Models\Examinateur;   


class ExaminateurController extends Controller
{
   public function index(Request $request)
{
    $centres = Centre::all();
    $centre_id = $request->centre_id ?? $centres->first()->id ?? null;

    $examinateurs = Examinateur::where('centre_id', $centre_id)
                    ->with('categories')
                    ->get();

    return view('examinateurs.index', compact('examinateurs','centres','centre_id'));
}


    public function create()
{
    $centres = Centre::all();
    $categories = Categorie::all();
    return view('examinateurs.create', compact('centres','categories'));
}


    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'centre_id' => 'required|exists:centres,id',
        'categorie_ids' => 'required|array',
        'categorie_ids.*' => 'exists:categories,id',
    ]);

    $examinateur = Examinateur::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'centre_id' => $request->centre_id,
        'actif' => $request->actif ?? true,
    ]);

    $examinateur->categories()->sync($request->categorie_ids);

    return redirect()->route('examinateurs.index')->with('success','Examinateur ajouté avec succès');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

   public function edit(Examinateur $examinateur)
{
    $centres = Centre::all();
    $categories = Categorie::all();
    return view('examinateurs.edit', compact('examinateur','centres','categories'));
}

public function update(Request $request, Examinateur $examinateur)
{
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'centre_id' => 'required|exists:centres,id',
        'categorie_ids' => 'required|array',
        'categorie_ids.*' => 'exists:categories,id',
    ]);

    $examinateur->update([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'centre_id' => $request->centre_id,
        'actif' => $request->actif ?? true,
    ]);

    $examinateur->categories()->sync($request->categorie_ids);

    return redirect()->route('examinateurs.index')->with('success','Examinateur mis à jour');
}
  public function destroy(Examinateur $examinateur)
{
    $examinateur->delete();
    return redirect()->route('examinateurs.index')->with('success','Examinateur supprimé');
}

}

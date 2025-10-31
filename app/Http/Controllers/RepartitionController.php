<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Jury;
use App\Models\Candidat;
use App\Models\Examinateur;
use App\Models\Categorie;
use App\Models\Session;
use Barryvdh\DomPDF\Facade\Pdf;

// Ajoute cette ligne pour que la classe Controller soit reconnue
use App\Http\Controllers\Controller;

class RepartitionController extends Controller
{
    public function index(Request $request)
{
    $sessions = \App\Models\Session::all();
    $categories = \App\Models\Categorie::all();
    $jurys = \App\Models\Jury::with(['examinateur', 'candidats.categorie', 'session'])->get();

    // Filtres
    if($request->session_id) {
        $jurys = $jurys->where('session_id', $request->session_id);
    }

    if($request->categorie_id) {
        $jurys = $jurys->map(function($jury) use ($request){
            $jury->candidats = $jury->candidats->filter(fn($c) => $c->categorie_id == $request->categorie_id);
            return $jury;
        });
    }

    if($request->jury_id) {
        $jurys = $jurys->where('id', $request->jury_id);
    }

    return view('repartitions.index', compact('jurys','sessions','categories'));
}
   public function exportPdf()
{
    $jurys = Jury::with(['examinateur','candidats.categorie','session'])->get();

    // Ajouter le numéro de vague pour chaque jury
    $jurys->each(function($jury, $index) {
        $jury->vague = $index + 1; // simple numérotation
    });

    $pdf = Pdf::loadView('repartitions.pdf', compact('jurys'));
    return $pdf->download('repartition.pdf');
}

 public function generer()
{
    DB::transaction(function() {

        $jurys = Jury::with('session', 'examinateur.categories')->get();
        $examinateurs = Examinateur::where('actif', true)->with('categories')->get();

        if ($jurys->isEmpty()) abort(400, "Aucun jury disponible.");
        if ($examinateurs->isEmpty()) abort(400, "Aucun examinateur actif.");

        // Vérification des catégories
        $categories = Categorie::all();
        foreach ($categories as $cat) {
            if ($examinateurs->filter(fn($e) => $e->categories->contains($cat->id))->isEmpty()) {
                abort(400, "Pas d'examinateur qualifié pour la catégorie {$cat->code}");
            }
        }

        // Vider les anciennes répartitions
        foreach ($jurys as $jury) {
            $jury->candidats()->detach();
        }

        // Assigner 1 examinateur par jury
        $jurys = $jurys->shuffle();
        $examinateurs = $examinateurs->shuffle();

        foreach ($jurys as $i => $jury) {
            $jury->examinateur_id = $examinateurs[$i % $examinateurs->count()]->id;
            $jury->save();
        }

        // Répartir les candidats
        $candidats = Candidat::with('categorie')->get()->groupBy('categorie_id');

        foreach ($candidats as $categorie_id => $group) {
            $cat = Categorie::find($categorie_id);
            $jurys_qualifies = $jurys->filter(fn($j) => 
                $j->examinateur->categories->contains($cat->id)
            )->values();

            $n_jurys = $jurys_qualifies->count();
            if ($n_jurys === 0) continue;

            $i = 0;
            foreach ($group as $candidat) {
                $jury = $jurys_qualifies[$i % $n_jurys];
                $jury->candidats()->attach($candidat->id);
                $i++;
            }
        }
    });

    return redirect()->back()->with('success', 'Répartition régénérée avec succès.');
}


}

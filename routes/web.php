<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\ExaminateurController;
use App\Http\Controllers\JuryController;
use App\Http\Controllers\RepartitionController;
use App\Http\Controllers\SessionController;
use Illuminate\Http\Request;
use App\Models\Candidat;
use App\Http\Controllers\UserController;


// Routes publiques (login, register, password reset, profile, logout)
require __DIR__.'/auth.php';

// Redirection racine
Route::get('/', function () {
    if(auth()->check()){
        $user = auth()->user();
        if($user->role === 'admin'){
            return redirect()->route('dashboard'); // admin
        } else {
            return redirect()->route('user.dashboard'); // user
        }
    }
    return redirect()->route('register');
});


// Routes protégées accessibles uniquement aux admins
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // CRUD
    Route::resource('candidats', CandidatController::class)->except(['show']); 
    Route::resource('examinateurs', ExaminateurController::class)->except(['show']);
    Route::resource('jurys', JuryController::class)->except(['show']);
    Route::resource('sessions', SessionController::class)->except(['show']);

    // Répartition
    Route::get('/repartitions', [RepartitionController::class, 'index'])->name('repartitions.index');
    Route::post('/repartitions/generer', [RepartitionController::class, 'generer'])->name('repartitions.generer');
    Route::get('/repartitions/export-pdf', [RepartitionController::class, 'exportPdf'])->name('repartitions.exportPdf');

    // Test
    Route::get('/test', fn() => include resource_path('views/candidats/test.php'));
});


Route::get('/api/users', function(Request $request) {
    $autoEcoleId = $request->query('auto_ecole_id');
    if (!$autoEcoleId) return response()->json([]);

    $users = \App\Models\User::where('auto_ecole_id', $autoEcoleId)
                ->where('role', 'user') // si tu veux exclure admin
                ->select('id', 'name', 'prenom', 'npi')
                ->get();

    return response()->json($users);
});


Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
});

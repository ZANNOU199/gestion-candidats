<x-app-layout>
    <div class="container my-5">

        <h2 class="mb-4 text-center">Répartition des Jurys</h2>

        <!-- FILTRES -->
        <form method="GET" action="{{ route('jurys.index') }}" class="row g-3 mb-5 bg-white p-4 rounded shadow">

            <div class="col-md-3">
    <label class="form-label">Session d'examen</label>
    <select name="session_id" class="form-select">
        <option value="">-- Toutes --</option>
        @foreach(App\Models\Session::all() as $session)
            <option value="{{ $session->id }}" {{ request('session_id') == $session->id ? 'selected' : '' }}>
                {{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F') }}
                {{ \Carbon\Carbon::parse($session->heure)->format('H:i') }}
            </option>
        @endforeach
    </select>
</div>


            <div class="col-md-3">
                <label class="form-label">Catégorie Permis</label>
                <select name="categorie_id" class="form-select">
                    <option value="">-- Toutes --</option>
                    @foreach(App\Models\Categorie::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->code }}
                        </option>
                    @endforeach     
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Jury</label>
                <select name="jury_id" class="form-select">
                    <option value="">-- Tous --</option>
                    @foreach($jurys as $jury)
                        <option value="{{ $jury->id }}" {{ request('jury_id') == $jury->id ? 'selected' : '' }}>
                            {{ $jury->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100">Filtrer</button>
            </div>

        </form>

        <!-- CARDS DES JURYS -->
        <div class="row justify-content-center">
            @foreach($jurys as $jury)
                <div class="col-12 mb-4">
                    <div class="card shadow">

                        <div class="card-header bg-dark text-white">
                            <strong>Jury : {{ $jury->nom }}</strong>
                            — Examinateur : <span class="fw-bold">{{ $jury->examinateur->nom ?? 'Non assigné' }}</span>
                        </div>

                        <div class="card-body">
                            <h5 class="mb-3">📋 Liste des candidats</h5>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom complet</th>
                                            <th>NPI</th>
                                            <th>Catégorie</th>
                                            <th>Vague</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($jury->candidats as $index => $candidat)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $candidat->nom }}</td>
                                                <td>{{ $candidat->npi }}</td>
                                                <td>{{ $candidat->categorie->code }}</td>
                                                <td>{{ ceil(($index + 1) / 10) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>

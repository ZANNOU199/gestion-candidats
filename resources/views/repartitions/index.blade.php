<x-app-layout>
    <div class="container my-5">

        <h2 class="mb-4 text-center">Répartition des candidats</h2>

        <!-- FILTRES -->
        <form method="GET" action="{{ route('repartitions.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Session :</label>
                <select name="session_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes</option>
                    @foreach($sessions as $s)
                        <option value="{{ $s->id }}" {{ request('session_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->date }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Catégorie :</label>
                <select name="categorie_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->code }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <!-- TABLEAU DES JURYS -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Jury</th>
                        <th>Examinateur</th>
                        <th>Candidats</th>
                        <th>Catégories gérées</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jurys as $jury)
                        <tr>
                            <td>{{ $jury->nom }}</td>
                            <td>{{ $jury->examinateur->nom ?? 'Non assigné' }}</td>
                            <td>
                                <ul class="mb-0">
                                    @foreach($jury->candidats as $c)
                                        <li>{{ $c->npi }} - {{ $c->nom }} {{ $c->prenom }} ({{ $c->categorie->code }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                @if($jury->examinateur)
                                    @foreach($jury->examinateur->categories as $cat)
                                        <span class="badge bg-primary">{{ $cat->code }}</span>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- STATISTIQUES -->
        <?php $total_candidats = $jurys->sum(fn($j) => $j->candidats->count()); ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total de candidats</h5>
                        <p class="card-text fs-4">{{ $total_candidats }}</p>
                    </div>
                </div>
            </div>

            @foreach($jurys as $jury)
                <div class="col-md-4">
                    <div class="card mb-3 text-center">
                        <div class="card-body">
                            <h5 class="card-title">Jury {{ $jury->nom }}</h5>
                            <p class="card-text">{{ $jury->candidats->count() }} candidats</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- BOUTONS -->
        <div class="d-flex gap-2 flex-wrap">
            <form method="POST" action="{{ route('repartitions.generer') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Générer / Régénérer la répartition</button>
            </form>

            <a href="{{ route('repartitions.exportPdf') }}" class="btn btn-secondary" target="_blank">
                Exporter PDF
            </a>
        </div>

    </div>
</x-app-layout>

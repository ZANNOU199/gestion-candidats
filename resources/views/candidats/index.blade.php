<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">
                <h1 class="mb-4 text-2xl font-bold text-center">Liste des Candidats</h1>

                {{-- Message de succès --}}
                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tableau des candidats --}}
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>NPI</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Auto-école</th>
                                <th>Catégorie</th>
                                <th>Session</th>
                                <th>Centre</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($candidats as $c)
                                <tr>
                                    <td>{{ $c->npi }}</td>
                                    <td>{{ $c->nom }}</td>
                                    <td>{{ $c->prenom }}</td>
                                    <td>{{ $c->autoEcole->nom }}</td>
                                    <td>{{ $c->categorie->description }}</td>
<td>
    {{ \Carbon\Carbon::parse($c->session->date)->translatedFormat('d F') }} 
    à {{ \Carbon\Carbon::parse($c->session->heure)->format('H:i') }}
</td>
                                    <td>{{ $c->centre->nom }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

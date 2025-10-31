<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">
                
                <h2 class="mb-4 text-center text-2xl font-bold">Examinateurs</h2>

                {{-- Filtre par centre --}}
                <form method="GET" action="{{ route('examinateurs.index') }}" class="mb-4">
                    <div class="d-flex justify-content-center">
                        <select name="centre_id" class="form-select w-auto" onchange="this.form.submit()">
                            @foreach($centres as $centre)
                                <option value="{{ $centre->id }}" {{ $centre->id == $centre_id ? 'selected' : '' }}>
                                    {{ $centre->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                {{-- Bouton Ajouter --}}
                <div class="mb-3 text-center">
                    <a href="{{ route('examinateurs.create') }}" class="btn btn-primary">
                        Ajouter un examinateur
                    </a>
                </div>

                {{-- Tableau responsive --}}
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Actif</th>
                                <th>Compétences (Catégories)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($examinateurs as $ex)
                                <tr>
                                    <td>{{ $ex->nom }}</td>
                                    <td>{{ $ex->prenom }}</td>
                                    <td>{{ $ex->actif ? 'Oui' : 'Non' }}</td>
                                    <td>
                                        @foreach($ex->categories as $cat)
                                            {{ $cat->code }}
                                        @endforeach
                                    </td>
                                    <td>
                                        <a href="{{ route('examinateurs.edit', $ex->id) }}" class="btn btn-sm btn-warning me-1">Modifier</a>
                                        <form method="POST" action="{{ route('examinateurs.destroy', $ex->id) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

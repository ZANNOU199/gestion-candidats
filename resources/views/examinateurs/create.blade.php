<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">

                <h2 class="mb-4 text-center text-2xl font-bold">Ajouter un Examinateur</h2>

                <form action="{{ route('examinateurs.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <!-- Nom -->
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                        </div>

                        <!-- Prénom -->
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                        </div>
                        
                        <!-- Centre -->
                        <div class="col-md-6">
                            <select class="form-select" name="centre_id" required>
                                <option value="" disabled selected>Centre</option>
                                @foreach($centres as $centre)
                                    <option value="{{ $centre->id }}">{{ $centre->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                                 <!-- Catégories de permis -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Catégories :</label>
                        <div class="row">
                            @foreach($categories as $cat)
                                <div class="col-6 col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categorie_ids[]" value="{{ $cat->id }}" id="cat{{ $cat->id }}">
                                        <label class="form-check-label" for="cat{{ $cat->id }}">
                                            {{ $cat->code }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                        <!-- Bouton Ajouter -->
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                        </div>

                    </div>

                    

                </form>

            </div>
        </div>
    </div>
</x-app-layout>

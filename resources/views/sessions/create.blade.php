<x-app-layout>
    <div class="container my-5">

        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white text-center">
                <h4>Créer une Session d'Examen</h4>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('sessions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Date de la session :</label>
                        <input type="date" name="date" class="form-control" required>
                        @error('date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Heure :</label>
                        <input type="time" name="heure" class="form-control" required>
                        @error('heure')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Centre :</label>
                        <select name="centre_id" class="form-select" required>
                            <option value="">-- Sélectionnez un centre --</option>
                            @foreach($centres as $centre)
                                <option value="{{ $centre->id }}">{{ $centre->nom }}</option>
                            @endforeach
                        </select>
                        @error('centre_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            Enregistrer la Session
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Sessions
        </h2>
    </x-slot>

    <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-4">
                <table class="table table-bordered table-striped w-full">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Centre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $session)
                            <tr>
                                <td>{{ $session->id }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F') }}</td>

                                <td>{{ $session->heure }}</td>
                                <td>{{ $session->centre->nom ?? 'Non assigné' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <a href="{{ route('sessions.create') }}" class="btn btn-primary mt-3">Créer une session</a>
            </div>
        </div>
    </main>
</x-app-layout>

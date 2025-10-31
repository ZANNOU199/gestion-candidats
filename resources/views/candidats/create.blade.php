<x-app-layout>
    <div class="container mt-5">
        <div class="mx-auto" style="max-width: 900px;">
            <h3 class="mb-4 text-2xl font-bold text-center">Ajouter un Candidat</h3>
            
            <form action="{{ route('candidats.store') }}" method="POST">
                @csrf
                <div class="row g-3" x-data="candidatSelector()">

                    <!-- Ligne 1 : Auto-école -->
                    <div class="col-md-4">
    <select class="form-select" x-on:change="loadUsers($event)" x-ref="autoecole" name="auto_ecole_id" required>
        <option value="" disabled selected>Auto-école</option>
        @foreach(App\Models\AutoEcole::all() as $ecole)
            <option value="{{ $ecole->id }}">{{ $ecole->nom }}</option>
        @endforeach
    </select>
</div>


                    <!-- Ligne 1 bis : Utilisateur -->
                    <div class="col-md-8">
                        <select id="user_id" class="form-select" name="user_id" required x-on:change="selectUser($event)">
                            <option value="" disabled selected>Sélectionner un utilisateur</option>
                        </select>
                    </div>

                    <!-- Ligne 2 : Nom, Prénom, NPI (readonly auto-fill) -->
                    <div class="col-md-4 mt-2">
                        <input type="text" class="form-control" name="nom" placeholder="Nom" readonly x-model="nom">
                    </div>
                    <div class="col-md-4 mt-2">
                        <input type="text" class="form-control" name="prenom" placeholder="Prénom" readonly x-model="prenom">
                    </div>
                    <div class="col-md-4 mt-2">
                        <input type="text" class="form-control" name="npi" placeholder="NPI" readonly x-model="npi">
                    </div>

                    <!-- Ligne 3 : Catégorie, Session, Centre -->
                    <div class="col-md-4 mt-2">
                        <select class="form-select" name="categorie_id" required>
                            <option value="" disabled selected>Catégorie</option>
                            @foreach(App\Models\Categorie::all() as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mt-2">
                        <select class="form-select" name="session_id" required>
                            <option value="" disabled selected>Session</option>
                            @foreach(App\Models\Session::all() as $session)
                                <option value="{{ $session->id }}">
                                    {{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F') }} 
                                    {{ \Carbon\Carbon::parse($session->heure)->format('H:i') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mt-2">
                        <select class="form-select" name="centre_id" required>
                            <option value="" disabled selected>Centre</option>
                            @foreach(App\Models\Centre::all() as $centre)
                                <option value="{{ $centre->id }}">{{ $centre->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Ligne 4 : Bouton Ajouter -->
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        function candidatSelector() {
            return {
                users: [],
                nom: '',
                prenom: '',
                npi: '',
                loadUsers(event) {
                    let autoEcoleId = event.target.value;
                    fetch('/api/users?auto_ecole_id=' + autoEcoleId)
                        .then(res => res.json())
                        .then(data => {
                            this.users = data;
                            let select = document.getElementById('user_id');
                            select.innerHTML = '<option value="" disabled selected>Sélectionner un utilisateur</option>';
                            data.forEach(u => {
                                let option = document.createElement('option');
                                option.value = u.id;
                                option.text = u.prenom + ' ' + u.name; // prénom + nom
                                select.add(option);
                            });
                            this.nom = '';
                            this.prenom = '';
                            this.npi = '';
                        });
                },
                selectUser(event) {
                    let userId = event.target.value;
                    let user = this.users.find(u => u.id == userId);
                    if(user){
                        this.nom = user.name; // champ name dans la table users
                        this.prenom = user.prenom;
                        this.npi = user.npi;
                    }
                }
            }
        }
    </script>
</x-app-layout>

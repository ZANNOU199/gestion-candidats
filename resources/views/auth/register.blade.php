<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
          <!-- Prénom -->
<div class="mt-4">
    <x-input-label for="prenom" :value="__('Prénom')" />
    <x-text-input id="prenom" class="block mt-1 w-full" type="text" name="prenom" required autofocus />
    <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
</div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
      
  <!-- Rôle -->
    <div class="mt-4">
        <x-input-label for="role" :value="__('Rôle')" />
        <select id="role" name="role"
            class="block mt-1 w-full border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500">
            <option value="user">Utilisateur</option>
            <option value="admin">Administrateur</option>
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <!-- NPI -->
    <div class="mt-4" id="npi-field">
        <x-input-label for="npi" :value="__('NPI')" />
        <x-text-input id="npi" name="npi" type="text" class="block mt-1 w-full" required />
        <x-input-error :messages="$errors->get('npi')" class="mt-2" />
    </div>

    <!-- Auto-école -->
    <div class="mt-4" id="autoecole-field">
        <x-input-label for="auto_ecole_id" :value="__('Auto-école')" />
        <select id="auto_ecole_id" name="auto_ecole_id" class="block mt-1 w-full border-gray-300 rounded-md" required>
            @foreach($autoEcoles as $auto)
                <option value="{{ $auto->id }}">{{ $auto->nom }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('auto_ecole_id')" class="mt-2" />
    </div>
    <script>
    const form = document.querySelector('form');
    const roleSelect = document.getElementById('role');
    const npiField = document.getElementById('npi-field');
    const npiInput = document.getElementById('npi');
    const autoField = document.getElementById('autoecole-field');
    const autoSelect = document.getElementById('auto_ecole_id');

    function toggleFields() {
        if (roleSelect.value === 'admin') {
            // Cacher les champs
            npiField.style.display = 'none';
            autoField.style.display = 'none';

            // Retirer required
            npiInput.removeAttribute('required');
            autoSelect.removeAttribute('required');
        } else {
            npiField.style.display = 'block';
            autoField.style.display = 'block';

            npiInput.setAttribute('required', 'required');
            autoSelect.setAttribute('required', 'required');
        }
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields();

    // Avant la soumission du formulaire
    form.addEventListener('submit', function(e) {
        if(roleSelect.value === 'admin') {
            // Forcer NPI et Auto-école à null
            npiInput.value = '';
            autoSelect.value = '';
        }
    });
</script>



        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

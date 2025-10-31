<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\AutoEcole;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
{
    $autoEcoles = AutoEcole::all();
    return view('auth.register', compact('autoEcoles'));
}


    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'npi' => 'nullable|string|required_if:role,user',
    'role' => ['required', 'string'],
    'auto_ecole_id' => ['nullable', 'exists:auto_ecoles,id'],
        ]);

        $user = User::create([
    'name' => $request->name,
    'prenom' => $request->prenom,
    'email' => $request->email,
    'npi' => $request->npi,
    'role' => $request->role,
    'auto_ecole_id' => $request->auto_ecole_id,
    'password' => Hash::make($request->password),
]);
        event(new Registered($user));

        Auth::login($user);

         if ($user->role === 'admin') {
        return redirect()->intended('/dashboard'); // admin
    } else {
        return redirect()->intended('/user/dashboard'); // utilisateur
    }
    }
}

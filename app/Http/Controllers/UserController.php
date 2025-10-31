<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;

class UserController extends Controller
{
    public function dashboard() {
        return view('user.dashboard'); // simple vue d'accueil
    }

}


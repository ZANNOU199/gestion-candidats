<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Candidat extends Model {
    protected $fillable = ['npi','nom','prenom','auto_ecole_id','categorie_id','session_id','centre_id'];

    public function autoEcole() {
        return $this->belongsTo(AutoEcole::class);
    }

    public function categorie() {
        return $this->belongsTo(Categorie::class);
    }

    public function session() {
        return $this->belongsTo(Session::class);
    }

    public function centre() {
        return $this->belongsTo(Centre::class);
    }

    public function jury() {
        return $this->belongsToMany(Jury::class, 'repartitions');
    }
}

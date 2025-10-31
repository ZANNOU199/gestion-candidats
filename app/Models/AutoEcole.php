<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutoEcole extends Model {
    protected $fillable = ['nom','adresse','email','telephone'];

    public function candidats() {
        return $this->hasMany(Candidat::class);
    }
}


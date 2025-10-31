<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centre extends Model {
    protected $fillable = ['nom','adresse'];

    public function examinateurs() {
        return $this->hasMany(Examinateur::class);
    }

    public function candidats() {
        return $this->hasMany(Candidat::class);
    }

    public function sessions() {
        return $this->hasMany(Session::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model {
    protected $fillable = ['code','description'];

    public function candidats() {
        return $this->hasMany(Candidat::class);
    }

    public function examinateurs() {
        return $this->belongsToMany(Examinateur::class, 'examinateur_permis');
    }
}


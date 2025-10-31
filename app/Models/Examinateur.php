<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Examinateur extends Model {
    protected $fillable = ['nom','prenom','centre_id','actif'];

    public function centre() {
        return $this->belongsTo(Centre::class);
    }

    public function categories() {
        return $this->belongsToMany(Categorie::class, 'examinateur_permis');
    }

    public function jury() {
        return $this->hasOne(Jury::class);
    }
}

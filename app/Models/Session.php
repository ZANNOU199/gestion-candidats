<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model {
    protected $fillable = ['date','heure','centre_id'];

    public function centre() {
        return $this->belongsTo(Centre::class);
    }

    public function candidats() {
        return $this->hasMany(Candidat::class);
    }

    public function jurys() {
        return $this->hasMany(Jury::class);
    }
}


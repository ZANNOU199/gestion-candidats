<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jury extends Model {
     protected $table = 'jurys';
    protected $fillable = ['nom','session_id','examinateur_id'];

    public function session() {
        return $this->belongsTo(Session::class);
    }

    public function examinateur() {
        return $this->belongsTo(Examinateur::class);
    }

    public function candidats() {
        return $this->belongsToMany(Candidat::class, 'repartitions');
    }
}

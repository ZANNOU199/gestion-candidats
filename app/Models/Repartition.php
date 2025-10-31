<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repartition extends Model {
    protected $fillable = ['jury_id','candidat_id'];

    public function jury() {
        return $this->belongsTo(Jury::class);
    }

    public function candidat() {
        return $this->belongsTo(Candidat::class);
    }
}


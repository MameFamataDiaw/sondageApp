<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;
    protected $fillable = [
        'titre',
        'contenu',
        'candidat_id',
        'secteur_id'];

    public function candidat(){
        return $this->belongsTo(Candidat::class);
    }
    public function secteur(){
        return $this->belongsTo(Secteur::class,'secteur_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;
    protected $fillable = [
        'secteur',
        'titre',
        'contenu',
        'candidat_id'];

    public function candidat(){
        return $this->belongsTo(Candidat::class);
    }
}

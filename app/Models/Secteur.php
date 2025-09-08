<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secteur extends Model
{
    use HasFactory;

    protected $table = 'secteurs';

    protected $fillable = ['nom', 'libelle']; // Champs modifiables

    // Relation avec Offres
    public function offres()
    {
        return $this->hasMany(Offre::class, 'secteur_id');
    }
}

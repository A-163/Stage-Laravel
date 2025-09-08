<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    // Définir les colonnes modifiables
    protected $fillable = ['nom', 'datenaissance', 'adress', 'contact', 'filiere_id'];

    // Relation avec la Filiere
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function candidatures()
{
    return $this->hasMany(Candidature::class);
}
}
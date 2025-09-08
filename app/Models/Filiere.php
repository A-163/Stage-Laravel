<?php

namespace App\Models;

use App\Models\Etablissement;

use App\Models\Niveau;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    protected $attributes = [
    //'etablissement_id' => 1, // ID d'un établissement par défaut
    //'niveau_id' => 1
    ];

    protected $fillable = ['nom', 'description'];

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class); 
    }

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function niveau()
{
    return $this->belongsTo(Niveau::class);
}
} 

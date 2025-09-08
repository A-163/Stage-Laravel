<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = ['dateducandidat', 'statut', 'offre_id', 'etudiant_id'];

    // Relation avec Offre
    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    // Relation avec Étudiant
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
}
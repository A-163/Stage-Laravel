<?php

namespace App\Models;

use App\Models\Offre;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'role', 'offre_id']; // Champs modifiables

    // Relation avec Offre
    public function offre()
    {
        return $this->belongsTo(Offre::class, 'offre_id');
    }
}

<?php

namespace App\Models;

use App\Models\TypeStage;

use App\Models\Secteur;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description'
    ];

    public function candidatures()
{
    return $this->hasMany(Candidature::class);
}

    public function typestage()
{
    return $this->belongsTo(\App\Models\TypeStage::class, 'typestage_id');
}

    public function secteur()
{
    return $this->belongsTo(\App\Models\Secteur::class, 'secteur_id');
}

    public function utilisateurs()
{
    return $this->hasMany(\App\Models\Utilisateur::class, 'offre_id');
}
}

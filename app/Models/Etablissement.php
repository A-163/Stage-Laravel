<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Filiere;

class Etablissement extends Model
{
    use HasFactory;

    //protected $table = 'etablissements';

    protected $fillable = ['nom', 'logo', 'ville', 'adresse', 'contact', 'email'];

    public function filiere()
    {
        return $this->hasMany(filiere::class);
    }
}
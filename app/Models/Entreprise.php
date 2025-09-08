<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory;

    protected $table = 'entreprises';

    // Les champs remplissables
    protected $fillable = ['nom', 'adresse', 'description', 'ville', 'logo', 'slogan', 'email', 'contact', 'politique'];
}

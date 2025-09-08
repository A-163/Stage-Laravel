<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeStage extends Model
{
    use HasFactory;

    protected $table = 'type_stages'; 

    protected $fillable = ['nom', 'description', 'duree'];

    public function offres()
{
    return $this->hasMany(\App\Models\Offre::class, 'typestage_id');
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kampovi extends Model
{
    use HasFactory;

    protected $table = 'kampovis';

    protected $fillable = [
        'naziv',
        'mesto',
        'datum_pocetka',
        'datum_zavrsetka',
        'broj_slobodnih_mesta',
        'kontakt'
    ];
    public function treninzi()
{
    return $this->hasMany(Trening::class, 'kamp_id'); 
}
}

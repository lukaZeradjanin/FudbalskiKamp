<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trening extends Model
{
    use HasFactory;

    protected $table = 'treninzi';

    protected $fillable = [
        'kamp_id',
        'trener_id',
        'naziv',
        'opis',
        'datum',
        'vreme',
    ];


    public function kamp()
    {
        return $this->belongsTo(Kampovi::class, 'kamp_id');
    }

   
    public function trener()
    {
        return $this->belongsTo(User::class, 'trener_id');
    }
}

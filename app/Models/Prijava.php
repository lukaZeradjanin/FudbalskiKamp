<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Kampovi;

class Prijava extends Model
{
    use HasFactory;
    protected $table = 'prijave';

    protected $fillable = [
        'ime',
        'prezime',
        'telefon',
        'kamp_id',
        'user_id',
        'status'
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function kamp()
{
    return $this->belongsTo(Kampovi::class, 'kamp_id');
}

}

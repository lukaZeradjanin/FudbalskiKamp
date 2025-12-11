<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Prijava;
use App\Models\Kampovi;

class UserController extends Controller
{
    public function profil()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Morate biti ulogovani.');
        }

        $prijave = Prijava::where('user_id', $user->id)
                         ->with('kamp')
                         ->orderBy('created_at', 'desc')
                         ->get();

        $kampovi = Kampovi::all();

        return view('profil', compact('user', 'prijave', 'kampovi'));
    }

   public function updateUser(Request $request, $id)
{
   
    $user = User::findOrFail($id);


    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'datum_rodjenja' => 'required|date',
    ]);


    $user->name = $request->name;
    $user->email = $request->email;
    $user->datum_rodjenja = $request->datum_rodjenja;
    $user->save();

    return redirect()->route('user.profil')->with('success', 'Profil uspešno ažuriran.');
}

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prijava;
use App\Models\Kampovi;
use App\Models\User;   
use Illuminate\Support\Facades\Auth;

class PrijavaController extends Controller
{

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Morate biti prijavljeni da biste se prijavili za kamp.');
        }

        $validated = $request->validate([
            'ime' => 'required|string|max:255',
            'prezime' => 'required|string|max:255',
            'telefon' => 'required|string|max:20',
            'kamp_id' => 'required|exists:kampovis,id'
        ]);

        $kamp = Kampovi::findOrFail($validated['kamp_id']);

        if ($kamp->broj_slobodnih_mesta <= 0) {
            return back()->with('error', 'Izabrani kamp je popunjen. Molimo izaberite drugi.');
        }


        $postojecaPrijava = Prijava::where('user_id', Auth::id())
                                  ->where('kamp_id', $validated['kamp_id'])
                                  ->first();

        if ($postojecaPrijava) {
            return back()->with('error', 'Već ste prijavljeni za ovaj kamp.');
        }


        Prijava::create([
            'user_id' => Auth::id(),
            'ime' => $validated['ime'],
            'prezime' => $validated['prezime'],
            'telefon' => $validated['telefon'],
            'kamp_id' => $validated['kamp_id'],
            'status' => 'pending'
        ]);


      $user = \App\Models\User::find(Auth::id());
if ($user && $user->uloga !== 'igrac') {
    $user->uloga = 'igrac';
    $user->save();
}


        $kamp->decrement('broj_slobodnih_mesta');

        return back()->with('success', 'Uspešno ste se prijavili za kamp!');
    }

    /**
     * Prikaži sve prijave korisnika
     */
    public function index()
    {
        $prijave = Prijava::with('kampovi')
                         ->where('user_id', Auth::id())
                         ->orderBy('created_at', 'desc')
                         ->get();

        return view('prijava.index', compact('prijave'));
    }

    /**
     * Otkaži prijavu
     */
    public function destroy($id)
    {
        $prijava = Prijava::where('id', $id)
                         ->where('user_id', Auth::id())
                         ->firstOrFail();


        $kamp = Kampovi::findOrFail($prijava->kamp_id);
        $kamp->increment('broj_slobodnih_mesta');


        $prijava->delete();

        return redirect()->back()->with('success', 'Prijava je uspešno otkazana.');
    }
}

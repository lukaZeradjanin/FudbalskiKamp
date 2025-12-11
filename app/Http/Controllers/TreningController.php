<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trening;
use App\Models\Kampovi;
use Illuminate\Support\Facades\Auth;

class TreningController extends Controller
{

    public function index()
    {
        $treninzi = Trening::with('kamp')->orderBy('datum', 'asc')->get();
        return view('treninzi.index', compact('treninzi'));
    }


    public function create($kamp_id = null)
    {
        $kampovi = Kampovi::all(); 
        return view('treninzi.create', compact('kampovi', 'kamp_id'));
    }


   public function store(Request $request)
{
    $request->validate([
        'naziv' => 'required|string|max:255',
        'opis' => 'nullable|string',
        'kamp_id' => 'required|exists:kampovis,id',
        'datum' => 'required|date',
        'vreme' => 'required',
    ]);

    Trening::create([
        'naziv' => $request->naziv,
        'opis' => $request->opis,
        'kamp_id' => $request->kamp_id,
        'datum' => $request->datum,
        'vreme' => $request->vreme,
        'trener_id' => Auth::id(),
    ]);

    return redirect()->route('treninzi.index')->with('success', 'Trening uspešno dodat!');
}


    public function edit($id)
    {
        $trening = Trening::findOrFail($id);
        $kampovi = Kampovi::all();
        return view('treninzi.edit', compact('trening', 'kampovi'));
    }


    public function update(Request $request, $id)
    {
        $trening = Trening::findOrFail($id);

        $request->validate([
            'naziv' => 'required|string|max:255',
            'opis' => 'nullable|string',
            'kamp_id' => 'required|exists:kampovis,id',
            'datum' => 'required|date',
            'vreme' => 'required',
        ]);

        $trening->update($request->all());

        return redirect()->route('treninzi.index')->with('success', 'Trening uspešno izmenjen!');
    }


    public function destroy($id)
    {
        $trening = Trening::findOrFail($id);
        $trening->delete();

        return redirect()->route('treninzi.index')->with('success', 'Trening obrisan!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Igrac;
use App\Models\Kampovi;
use App\Models\Trener;
use App\Models\User;
use App\Models\Prijava;
use App\Models\Trening;

class AdminController extends Controller
{

    public function dashboard()
    {
        $kampovi = Kampovi::all();
        $korisnici = User::all();
     $treninzi = Trening::all();

        $igraci = User::where('uloga', 'igrac')->get();
        $treneri = User::where('uloga', 'trener')->get();


        $prijave = Prijava::with(['user', 'kamp'])->get();


        return view('admin.dashboard', compact('kampovi', 'korisnici', 'igraci', 'treneri', 'prijave','treninzi'));
    }


    public function createKamp()
{
    return view('admin.kampovi.create');
}

public function storeKamp(Request $request)
{
    $request->validate([
        'naziv' => 'required|string|max:255',
        'mesto' => 'required|string|max:255',
        'datum_pocetka' => 'required|date',
        'datum_zavrsetka' => 'required|date|after_or_equal:datum_pocetka',
        'broj_slobodnih_mesta' => 'required|integer|min:1',
        'kontakt' => 'required|string|max:255',
    ]);

    Kampovi::create($request->all());

    return redirect()->route('admin.dashboard')->with('success', 'Kamp uspešno dodat!');
}

public function editKamp($id)
{
    $kamp = Kampovi::findOrFail($id);
    return view('admin.kampovi.edit', compact('kamp'));
}

public function updateKamp(Request $request, $id)
{
    $request->validate([
        'naziv' => 'required|string|max:255',
        'mesto' => 'required|string|max:255',
        'datum_pocetka' => 'required|date',
        'datum_zavrsetka' => 'required|date|after_or_equal:datum_pocetka',
        'broj_slobodnih_mesta' => 'required|integer|min:1',
        'kontakt' => 'required|string|max:255',
    ]);

    $kamp = Kampovi::findOrFail($id);
    $kamp->update($request->all());

    return redirect()->route('admin.dashboard')->with('success', 'Kamp uspešno izmenjen!');
}

public function destroyKamp($id)
{
    $kamp = Kampovi::findOrFail($id);
    $kamp->delete();

    return redirect()->route('admin.dashboard')->with('success', 'Kamp obrisan!');
}
// Create User
public function createUser()
{
    return view('admin.user.create');
}

// Store User
public function storeUser(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'uloga' => 'required|in:admin,igrac,trener',
        'datum_rodjenja' => 'required|date',
        'password' => 'required|string|min:8|confirmed',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'uloga' => $request->uloga,
        'datum_rodjenja' => $request->datum_rodjenja,
        'password' => bcrypt($request->password),
    ]);

    return redirect()->route('admin.dashboard')->with('success', 'Korisnik uspešno dodat!');
}

// Edit User
public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin.user.edit', compact('user'));
}

// Update User
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$user->id,
        'uloga' => 'required|in:admin,igrac,trener',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->uloga = $request->uloga;
    if($request->password){
        $user->password = bcrypt($request->password);
    }
    $user->save();

    return redirect()->route('admin.dashboard')->with('success', 'Korisnik uspešno izmenjen!');
}


public function destroyUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.dashboard')->with('success', 'Korisnik obrisan!');
}

  public function prijave()
    {
        $prijave = Prijava::with('kamp', 'user')->orderBy('created_at', 'desc')->get();
        return view('admin.prijave', compact('prijave'));
    }

    // Ažuriranje statusa prijave
    public function updatePrijavaStatus(Request $request, $id)
    {
        $prijava = Prijava::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $prijava->status = $request->status;
        $prijava->save();

        return redirect()->back()->with('success', 'Status prijave uspešno ažuriran.');
    }
    public function updatePrijava(Request $request, $id)
{
    $prijava = Prijava::findOrFail($id);

    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled',
    ]);

    $prijava->status = $request->status;
    $prijava->save();

    return redirect()->back()->with('success', 'Status prijave uspešno ažuriran.');
}

public function createTrening()
{
    $kampovi = Kampovi::all();
    $treneri = User::where('uloga', 'trener')->get();
    return view('admin.treninzi1.create', compact('kampovi', 'treneri'));
}


public function storeTrening(Request $request)
{
    $request->validate([
        'naziv' => 'required|string|max:255',
        'opis' => 'nullable|string',
        'datum' => 'required|date',
        'vreme' => 'required',
        'kamp_id' => 'required|exists:kampovis,id',
        'trener_id' => 'required|exists:users,id',
    ]);

    Trening::create($request->all());

    return redirect()->route('admin.dashboard')->with('success', 'Trening uspešno dodat!');
}

public function editTrening($id)
{
    $trening = Trening::findOrFail($id);
    $kampovi = Kampovi::all();
    $treneri = User::where('uloga', 'trener')->get();

    return view('admin.treninzi1.edit', compact('trening', 'kampovi', 'treneri'));
}

public function updateTrening(Request $request, $id)
{
    $trening = Trening::findOrFail($id);

    $request->validate([
        'naziv' => 'required|string|max:255',
        'opis' => 'nullable|string',
        'datum' => 'required|date',
        'vreme' => 'required',
        'kamp_id' => 'required|exists:kampovis,id',
        'trener_id' => 'required|exists:users,id',
    ]);

    $trening->update($request->all());

    return redirect()->route('admin.dashboard')->with('success', 'Trening uspešno izmenjen!');
}


public function destroyTrening($id)
{
    $trening = Trening::findOrFail($id);
    $trening->delete();

    return redirect()->route('admin.dashboard')->with('success', 'Trening obrisan!');
}



}


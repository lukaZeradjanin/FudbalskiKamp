<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('register');
    }
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
{

    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:8',
    ]);

    $remember = $request->has('remember');

    if (Auth::attempt($validated, $remember)) {
        $request->session()->regenerate();


        return redirect()->route('welcome');
    }


    return back()->withErrors([
        'email' => 'Neispravan email ili lozinka',
    ])->withInput();
}
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'datum_rodjenja' => 'required|date',
            'password' => 'required|string|min:8|confirmed'
        ]);


        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'datum_rodjenja' => $validated['datum_rodjenja'],
            'password' => bcrypt($validated['password']),
            'uloga' => 'korisnik'
        ]);


        Auth::login($user);


        return redirect()->route('show.login')->with('success', 'Uspešna registracija!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

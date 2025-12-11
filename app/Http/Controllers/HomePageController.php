<?php

namespace App\Http\Controllers;

use App\Models\Kampovi;
use App\Notifications\SendContactForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Models\Trening;



class HomePageController extends Controller
{
    public function index()
    {
        $kampovi = Kampovi::all();
        $treninzi = Trening::all();

        return view('welcome',compact('kampovi','treninzi'));
    }
    public function about()
{
    return view('okampu');
}

    public function contact()
    {
        return view('kontakt');
    }
    public function sendContact(Request $request)
{

    $data = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'message' => 'required|string',
    ]);

  Notification::route('mail', 'lukaze03@gmail.com')
    ->notify(new SendContactForm($data));

return redirect()->route('contact')->with('success', 'Hvala, vaša poruka je poslata.Kontakiraemo vas u najkracem mogucem roku');


}
}

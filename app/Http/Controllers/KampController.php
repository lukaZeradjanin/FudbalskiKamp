<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kampovi;

class KampController extends Controller
{
    public function filter(Request $request)
    {
        $query = Kampovi::query();

        
        if($request->filled('mesto')) {
            $query->where('mesto', 'like', '%' . $request->mesto . '%');
        }


        if($request->filled('datum_od')) {
            $query->whereDate('datum_pocetka', '>=', $request->datum_od);
        }


        if($request->filled('datum_do')) {
            $query->whereDate('datum_zavrsetka', '<=', $request->datum_do);
        }


        if($request->filled('slobodna_mesta')) {
            $query->where('broj_slobodnih_mesta', '>=', $request->slobodna_mesta);
        }

        $kampovi = $query->get();

        return view('kampovi1.filter', compact('kampovi'));
    }
}
?>

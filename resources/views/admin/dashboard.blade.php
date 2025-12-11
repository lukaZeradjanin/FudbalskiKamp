@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-100 py-10">
    <div class="container mx-auto px-6 max-w-7xl space-y-8">


        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-green-800 mb-2">Admin Dashboard</h1>
            <p class="text-gray-600">Pregled kampova, korisnika, igrača, trenera, prijava i treninga</p>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">


            <div class="bg-white shadow-lg rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">Kampovi</h2>
                    <a href="{{ route('kampovi.create') }}" class="btn bg-blue-600 hover:bg-blue-700 text-white">Dodaj Kamp</a>
                </div>
                @if($kampovi->isEmpty())
                    <p class="text-gray-500">Nema dostupnih kampova.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Naziv</th>
                                    <th class="px-4 py-2 text-left">Mesto</th>
                                    <th class="px-4 py-2 text-left">Početak</th>
                                    <th class="px-4 py-2 text-left">Završetak</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($kampovi as $kamp)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $kamp->naziv }}</td>
                                    <td class="px-4 py-2">{{ $kamp->mesto }}</td>
                                    <td class="px-4 py-2">{{ $kamp->datum_pocetka }}</td>
                                    <td class="px-4 py-2">{{ $kamp->datum_zavrsetka }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('kampovi.edit', $kamp->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Izmeni</a>
                                        <form action="{{ route('kampovi.destroy', $kamp->id) }}" method="POST" onsubmit="return confirm('Da li si siguran da želiš da obrišeš ovaj kamp?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white">Obriši</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>


            <div class="bg-white shadow-lg rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">Korisnici</h2>
                    <a href="{{ route('admin.user.create') }}" class="btn bg-blue-600 hover:bg-blue-700 text-white">Dodaj Korisnika</a>
                </div>
                @if($korisnici->isEmpty())
                    <p class="text-gray-500">Nema dostupnih korisnika.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Ime</th>
                                    <th class="px-4 py-2 text-left">Email</th>
                                    <th class="px-4 py-2 text-left">Uloga</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($korisnici as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $user->name }}</td>
                                    <td class="px-4 py-2">{{ $user->email }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 rounded text-xs {{ $user->uloga === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $user->uloga }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Izmeni</a>
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Da li si siguran da želiš da obrišeš ovog korisnika?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white">Obriši</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>


            <div class="bg-white shadow-lg rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">Igrači</h2>
                   <a href="{{ route('admin.user.create', ['uloga' => 'igrac']) }}" class="btn bg-blue-600 hover:bg-blue-700 text-white">Dodaj Igrača</a>
                </div>
                @if($igraci->isEmpty())
                    <p class="text-gray-500">Nema dostupnih igrača.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Ime</th>
                                    <th class="px-4 py-2 text-left">Email</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($igraci as $igrac)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium">{{ $igrac->name }}</td>
                                    <td class="px-4 py-2 text-gray-600">{{ $igrac->email }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('admin.user.edit', $igrac->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Izmeni</a>
                                        <form action="{{ route('admin.user.destroy', $igrac->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white">Obriši</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Treneri --}}
            <div class="bg-white shadow-lg rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">Treneri</h2>
                   <a href="{{ route('admin.user.create', ['uloga' => 'trener']) }}" class="btn bg-blue-600 hover:bg-blue-700 text-white">Dodaj Trenera</a>
                </div>
                @if($treneri->isEmpty())
                    <p class="text-gray-500">Nema dostupnih trenera.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Ime</th>
                                    <th class="px-4 py-2 text-left">Email</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($treneri as $trener)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium">{{ $trener->name }}</td>
                                    <td class="px-4 py-2 text-gray-600">{{ $trener->email }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('admin.user.edit', $trener->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Izmeni</a>
                                        <form action="{{ route('admin.user.destroy', $trener->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white">Obriši</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>


            <div class="bg-white shadow-lg rounded-xl p-6 lg:col-span-2">
                <h2 class="text-2xl font-semibold text-blue-600 mb-4">Prijave</h2>
                @if($prijave->isEmpty())
                    <p class="text-gray-500">Nema prijava.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Korisnik</th>
                                    <th class="px-4 py-2 text-left">Kamp</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($prijave as $prijava)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $prijava->user->name ?? 'Nepoznat' }}</td>
                                    <td class="px-4 py-2">{{ $prijava->kamp->naziv ?? 'Nepoznat' }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($prijava->status) }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <form action="{{ route('admin.prijave.updateStatus', $prijava->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="border rounded px-2 py-1">
                                                <option value="pending" {{ $prijava->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ $prijava->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                <option value="cancelled" {{ $prijava->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            <button type="submit" class="btn bg-green-500 hover:bg-green-600 text-white">Ažuriraj</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            
            <div class="bg-white shadow-lg rounded-xl p-6 lg:col-span-2">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">Treninzi</h2>
                    <a href="{{ route('admin.treninzi1.create') }}" class="btn bg-blue-600 hover:bg-blue-700 text-white">Dodaj Trening</a>
                </div>
                @if($treninzi->isEmpty())
                    <p class="text-gray-500">Nema treninga.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">Naziv</th>
                                    <th class="px-4 py-2 text-left">Opis</th>
                                    <th class="px-4 py-2 text-left">Kamp</th>
                                    <th class="px-4 py-2 text-left">Trener</th>
                                    <th class="px-4 py-2 text-left">Datum</th>
                                    <th class="px-4 py-2 text-left">Vreme</th>
                                    <th class="px-4 py-2 text-left">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($treninzi as $trening)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $trening->naziv }}</td>
                                    <td class="px-4 py-2">{{ $trening->opis }}</td>
                                    <td class="px-4 py-2">{{ $trening->kamp->naziv ?? 'Nepoznat' }}</td>
                                    <td class="px-4 py-2">{{ $trening->trener->name ?? 'Nepoznat' }}</td>
                                    <td class="px-4 py-2">{{ $trening->datum }}</td>
                                    <td class="px-4 py-2">{{ $trening->vreme }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('admin.treninzi1.edit', $trening->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Izmeni</a>
                                        @if(auth()->check() && auth()->user()->uloga === 'admin')
                                        <form action="{{ route('admin.treninzi1.destroy', $trening->id) }}" method="POST" onsubmit="return confirm('Da li si siguran da želiš da obrišeš ovaj trening?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white">Obriši</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

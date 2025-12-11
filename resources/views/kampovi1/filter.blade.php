@extends('layouts.app')

@section('title', 'Pretraga kampova')

@section('content')
<div class="container mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold mb-6">Pretraga kampova</h1>

    <!-- Forma za filter -->
    <form method="GET" action="{{ route('kampovi1.filter') }}" class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">
        <input type="text" name="mesto" placeholder="Mesto" value="{{ request('mesto') }}" class="border p-2 rounded">
        <input type="date" name="datum_od" placeholder="Datum od" value="{{ request('datum_od') }}" class="border p-2 rounded">
        <input type="date" name="datum_do" placeholder="Datum do" value="{{ request('datum_do') }}" class="border p-2 rounded">
        <input type="number" name="slobodna_mesta" placeholder="Minimalno slobodnih mesta" value="{{ request('slobodna_mesta') }}" class="border p-2 rounded" min="1">
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Traži</button>
            <a href="{{ route('kampovi1.filter') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Reset</a>
        </div>
    </form>

    <!-- Rezultati -->
    @if($kampovi->isEmpty())
        <p class="text-gray-500">Nema kampova koji zadovoljavaju kriterijume.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($kampovi as $kamp)
                <div class="border border-blue-500 rounded-lg p-6 shadow flex flex-col">
                    <h5 class="text-lg font-bold text-center mb-2">{{ $kamp->naziv }}</h5>
                    <p class="text-center text-gray-600 mb-2">{{ $kamp->mesto }}</p>
                    <p class="flex-grow text-gray-700 text-center mb-2">{{ $kamp->Opis }}</p>
                    <p class="text-center text-sm text-gray-500 mb-1">
                        Datum: {{ \Carbon\Carbon::parse($kamp->datum_pocetka)->format('d.m.Y') }} - {{ \Carbon\Carbon::parse($kamp->datum_zavrsetka)->format('d.m.Y') }}
                    </p>
                    <p class="text-center mb-2">Slobodna mesta: {{ $kamp->broj_slobodnih_mesta }}</p>

                    <!-- Dugme za rezervaciju samo za igrače -->
                    @auth
                        @if(Auth::user()->uloga !== 'trener')
                            @if($kamp->broj_slobodnih_mesta > 0)
                                <button onclick="document.getElementById('prijavaModal').classList.remove('hidden'); document.getElementById('kamp_id').value={{ $kamp->id }}"
                                        class="mt-2 bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 text-center">
                                    Rezerviši
                                </button>
                            @else
                                <p class="mt-2 text-red-600 font-semibold text-center">Popunjeno</p>
                            @endif
                        @endif
                    @endauth

                    <!-- Gost -->
                    @guest
                        <p class="text-gray-400 text-center mb-2">Prijavite se da rezervišete kamp</p>
                        <a href="{{ route('login') }}"
                           class="mt-2 bg-gray-400 text-white py-2 px-4 rounded text-center block hover:bg-gray-500">
                           Prijavite se
                        </a>
                    @endguest
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- MODAL PRIJAVA -->
<div id="prijavaModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-2xl shadow-lg p-6 w-96 relative">
        <button onclick="document.getElementById('prijavaModal').classList.add('hidden')"
                class="absolute top-2 right-2 text-gray-500 hover:text-black">✕</button>
        <h2 class="text-xl font-bold mb-4">Prijava za kamp</h2>
        <form method="POST" action="{{ route('prijava.store') }}">
            @csrf
            <div class="mb-3">
                <label for="ime" class="block text-sm font-medium">Ime</label>
                <input type="text" name="ime" id="ime" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
            </div>
            <div class="mb-3">
                <label for="prezime" class="block text-sm font-medium">Prezime</label>
                <input type="text" name="prezime" id="prezime" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
            </div>
            <div class="mb-3">
                <label for="telefon" class="block text-sm font-medium">Telefon</label>
                <input type="text" name="telefon" id="telefon" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
            </div>
            <div class="mb-3">
                <label for="kamp_id" class="block text-sm font-medium">Izaberi kamp</label>
                <select name="kamp_id" id="kamp_id" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                    @foreach($kampovi as $kamp)
                        <option value="{{ $kamp->id }}">{{ $kamp->naziv }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('prijavaModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Otkaži</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Pošalji</button>
            </div>
        </form>
    </div>
</div>
@endsection

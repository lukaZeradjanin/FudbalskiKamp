@extends('layouts.app')

@section('title', 'Izmeni Kamp')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg mt-10">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Izmeni kamp</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kampovi.update', $kamp->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Naziv</label>
            <input type="text" name="naziv" value="{{ old('naziv', $kamp->naziv) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Mesto</label>
            <input type="text" name="mesto" value="{{ old('mesto', $kamp->mesto) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Datum početka</label>
            <input type="date" name="datum_pocetka" value="{{ old('datum_pocetka', $kamp->datum_pocetka) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Datum završetka</label>
            <input type="date" name="datum_zavrsetka" value="{{ old('datum_zavrsetka', $kamp->datum_zavrsetka) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Broj slobodnih mesta</label>
            <input type="number" name="broj_slobodnih_mesta" value="{{ old('broj_slobodnih_mesta', $kamp->broj_slobodnih_mesta) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Kontakt</label>
            <input type="text" name="kontakt" value="{{ old('kontakt', $kamp->kontakt) }}" class="w-full border rounded p-2" required>
        </div>

        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded transition">
            Sačuvaj izmene
        </button>
    </form>
</div>
@endsection

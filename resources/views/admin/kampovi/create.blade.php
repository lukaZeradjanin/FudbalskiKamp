@extends('layouts.app')

@section('title', 'Dodaj Kamp')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg mt-10">
    <h2 class="text-2xl font-bold mb-4">Dodaj novi kamp</h2>
    <form action="{{ route('kampovi.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Naziv</label>
            <input type="text" name="naziv" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Mesto</label>
            <input type="text" name="mesto" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Datum početka</label>
            <input type="date" name="datum_pocetka" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Datum završetka</label>
            <input type="date" name="datum_zavrsetka" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Broj slobodnih mesta</label>
            <input type="number" name="broj_slobodnih_mesta" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Kontakt</label>
            <input type="text" name="kontakt" class="w-full border rounded p-2" required>
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Sačuvaj</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dodaj trening')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Dodaj novi trening</h1>

    <form action="{{ route('treninzi.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block">Naziv:</label>
            <input type="text" name="naziv" class="w-full border px-3 py-2" required>
        </div>

        <div>
            <label class="block">Opis:</label>
            <textarea name="opis" class="w-full border px-3 py-2"></textarea>
        </div>

        <div>
            <label class="block">Kamp:</label>
            <select name="kamp_id" class="w-full border px-3 py-2" required>
                <option value="">-- Izaberi kamp --</option>
                @foreach($kampovi as $kamp)
                    <option value="{{ $kamp->id }}">{{ $kamp->naziv }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block">Datum:</label>
            <input type="date" name="datum" class="w-full border px-3 py-2" required>
        </div>

        <div>
            <label class="block">Vreme:</label>
            <input type="time" name="vreme" class="w-full border px-3 py-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Sačuvaj</button>
        <a href="{{ route('treninzi.index') }}" class="ml-2 bg-gray-500 text-white px-4 py-2 rounded">Nazad</a>
    </form>
</div>
@endsection

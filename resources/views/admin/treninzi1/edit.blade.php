@extends('layouts.app')

@section('title', 'Izmeni Trening')

@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl bg-white shadow-lg rounded-xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Izmeni Trening</h1>

    <form action="{{ route('admin.treninzi1.update', $trening->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Naziv</label>
            <input type="text" name="naziv" value="{{ old('naziv', $trening->naziv) }}" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Opis</label>
            <textarea name="opis" class="w-full border px-3 py-2 rounded">{{ old('opis', $trening->opis) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Datum</label>
            <input type="date" name="datum" value="{{ old('datum', $trening->datum) }}" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Vreme</label>
            <input type="time" name="vreme" value="{{ old('vreme', $trening->vreme) }}" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Kamp</label>
            <select name="kamp_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">Izaberi kamp</option>
                @foreach($kampovi as $kamp)
                    <option value="{{ $kamp->id }}" {{ $trening->kamp_id == $kamp->id ? 'selected' : '' }}>{{ $kamp->naziv }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Trener</label>
            <select name="trener_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">Izaberi trenera</option>
                @foreach($treneri as $trener)
                    <option value="{{ $trener->id }}" {{ $trening->trener_id == $trener->id ? 'selected' : '' }}>{{ $trener->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn bg-yellow-500 hover:bg-yellow-600 text-white">Sačuvaj izmene</button>
    </form>
</div>
@endsection

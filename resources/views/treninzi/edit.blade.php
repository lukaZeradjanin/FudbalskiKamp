@extends('layouts.app')

@section('title', 'Izmeni trening')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Izmeni trening</h1>

    <form action="{{ route('treninzi.update', $trening->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Naziv:</label>
            <input type="text" name="naziv" value="{{ $trening->naziv }}" class="w-full border px-3 py-2" required>
        </div>

        <div>
            <label class="block">Opis:</label>
            <textarea name="opis" class="w-full border px-3 py-2">{{ $trening->opis }}</textarea>
        </div>

        <div>
            <label class="block">Kamp:</label>
            <select name="kamp_id" class="w-full border px-3 py-2" required>
                @foreach($kampovi as $kamp)
                    <option value="{{ $kamp->id }}" @if($kamp->id == $trening->kamp_id) selected @endif>
                        {{ $kamp->naziv }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block">Datum:</label>
            <input type="date" name="datum" value="{{ $trening->datum }}" class="w-full border px-3 py-2" required>
        </div>

        <div>
            <label class="block">Vreme:</label>
            <input type="time" name="vreme" value="{{ $trening->vreme }}" class="w-full border px-3 py-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Sačuvaj izmene</button>
        <a href="{{ route('treninzi.index') }}" class="ml-2 bg-gray-500 text-white px-4 py-2 rounded">Nazad</a>
    </form>
</div>
@endsection
